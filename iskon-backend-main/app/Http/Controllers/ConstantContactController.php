<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use App\Models\Token;
use App\Models\User;

class ConstantContactController extends Controller
{

    protected $accessToken;
    public function __construct()
    {
        // Access token ko aap DB me save karke bhi nikal sakte ho
        $this->accessToken = Token::where('provider', 'constant_contact')->first();
    }

    public function fetchTemplates()
    {
        $token = Token::where('provider', 'constant_contact')->first();

        $response = Http::withToken($token)
            ->get('https://api.cc.email/v3/email_templates');

        if($response->successful()) {
            $templates = $response->json()['templates'] ?? [];
            return view('admin.e_blast.templates', compact('templates'));
        } else {
            return back()->withErrors('Failed to fetch templates from Constant Contact');
        }
    }

    public function createCampaign(Request $request)
{
    $token = env('CONSTANT_CONTACT_ACCESS_TOKEN');

    $data = [
        "name" => "My Campaign",
        "email_campaign_activities" => [
            [
                "template_id" => $request->template_id,
                "from_email" => "you@domain.com",
                "from_name" => "Your Name",
                "reply_to_email" => "reply@domain.com",
                "subject" => "Campaign Subject"
            ]
        ]
    ];

    $response = Http::withToken($token)
        ->post('https://api.cc.email/v3/email_campaigns', $data);

    return $response->json();
}
     // Step 1: Redirect user to Constant Contact login
    public function connect()
    {
        $query = http_build_query([
            'client_id'     => env('CONSTANT_CONTACT_API_KEY'),
            'redirect_uri'  => env('CONSTANT_CONTACT_REDIRECT_URI'),
            'response_type' => 'code',
            'scope'         => 'contact_data campaign_data offline_access',
        ]);

        return redirect("https://authz.constantcontact.com/oauth2/default/v1/authorize?$query");
    }

    // Step 2: Callback - Save Tokens
    public function callback_old(Request $request)
    {
        $response = Http::asForm()->post('https://authz.constantcontact.com/oauth2/default/v1/token', [
            'code'          => $request->code,
            'client_id'     => env('CONSTANT_CONTACT_API_KEY'),
            'client_secret' => env('CONSTANT_CONTACT_SECRET'),
            'redirect_uri'  => env('CONSTANT_CONTACT_REDIRECT_URI'),
            'grant_type'    => 'authorization_code',
        ]);

        $data = $response->json();

        DB::table('tokens')->updateOrInsert(
            ['provider' => 'constant_contact'],
            [
                'access_token'  => $data['access_token'] ?? null,
                'refresh_token' => $data['refresh_token'] ?? null,
                'expires_in'    => now()->addSeconds($data['expires_in'] ?? 0),
                'updated_at'    => now(),
            ]
        );

        return redirect()->route('campaign.form')->with('success', 'Connected with Constant Contact!');
    }

    // Step 3: Add Contact
    public function addContact(Request $request)
    {
        $token = DB::table('tokens')->where('provider', 'constant_contact')->value('access_token');

        $response = Http::withToken($token)->post(env('CONSTANT_CONTACT_BASE_URL') . '/contacts', [
            "email_address" => ["address" => $request->email],
            "first_name"    => $request->first_name,
            "last_name"     => $request->last_name,
            "list_memberships" => [$request->list_id] // Constant Contact list ID
        ]);

        return back()->with('success', 'Contact added: ' . json_encode($response->json()));
    }

    // Step 4: Show Campaign Form
    public function showCampaignForm()
    {
        return view('admin.campaign_form');
    }

    // Step 5: Create Campaign
    public function createCampaign2(Request $request)
    {
        $token = DB::table('tokens')->where('provider', 'constant_contact')->value('access_token');

        $response = Http::withToken($token)
            ->post(env('CONSTANT_CONTACT_BASE_URL') . '/email_campaigns', [
                "name" => $request->title,
                "email_campaign_activities" => [[
                    "format_type" => 5,
                    "from_email" => $request->from_email,
                    "from_name" => $request->from_name,
                    "reply_to_email" => $request->reply_to,
                    "subject" => $request->subject,
                    "html_content" => $request->content,
                ]]
            ]);

        $data = $response->json();

        return back()->with('success', 'Campaign created: ' . json_encode($data));
    }

    // Step 6: Schedule Campaign
    public function scheduleCampaign(Request $request)
    {
        $token = DB::table('tokens')->where('provider', 'constant_contact')->value('access_token');

        $response = Http::withToken($token)
            ->post(env('CONSTANT_CONTACT_BASE_URL') . "/email_campaign_activity_schedules", [
                "email_campaign_activity_id" => $request->campaign_activity_id,
                "scheduled_date" => $request->send_now
                    ? now()->toIso8601String()
                    : now()->addMinutes($request->delay ?? 10)->toIso8601String(),
            ]);

        return back()->with('success', 'Campaign scheduled: ' . json_encode($response->json()));
    }

   public function redirectToConstantContact(Request $request)
    {
       
      
        $state = Str::random(40); // random string generate
        session(['oauth_state' => $state]);

        $query = http_build_query([
            'client_id' => env('CONSTANT_CONTACT_API_KEY'),
            'redirect_uri' => env('CONSTANT_CONTACT_REDIRECT_URI'),
            'response_type' => 'code',
            'scope' => 'contact_data campaign_data account_read offline_access',
            'state' => $state,
        ]);

        return redirect("https://authz.constantcontact.com/oauth2/default/v1/authorize?$query");
    }

    public function callback(Request $request)
    {
        
        if ($request->state !== session('oauth_state')) {
            abort(403, 'Invalid state parameter');
        }

         $response = Http::asForm()->post('https://authz.constantcontact.com/oauth2/default/v1/token', [
            'code' => $request->code,
            'redirect_uri' => env('CONSTANT_CONTACT_REDIRECT_URI'),
            'grant_type' => 'authorization_code',
            'client_id' => env('CONSTANT_CONTACT_API_KEY'),
            'client_secret' => env('CONSTANT_CONTACT_CLIENT_SECRET'),
        ]);
        $tokenData = $response->json();
        $accessToken = $tokenData['access_token'] ?? null;
        if (!$accessToken) {
            return response()->json(['error' => 'Access token not found', 'response' => $tokenData], 400);
        }

       Token::updateOrCreate(
            ['provider' => 'constant_contact'],
            [
                'access_token' => $tokenData['access_token'],
                'refresh_token' => $tokenData['refresh_token'] ?? '',
                'expires_in'   => now()->addSeconds($tokenData['expires_in']),
            ]
        );   
        // dd($tokenData);
        return $tokenData['access_token'];
        // return response()->json([
        //     'token' => $tokenData,
        //     'account_summary' => $accountResponse->json(),
        //     'contacts' => $contactsResponse->json()
        // ]);

        
    }

    // public function callback(Request $request)
    // {
        
    //     if ($request->state !== session('oauth_state')) {
    //         abort(403, 'Invalid state parameter');
    //     }

    //      $response = Http::asForm()->post('https://authz.constantcontact.com/oauth2/default/v1/token', [
    //         'code' => $request->code,
    //         'redirect_uri' => env('CONSTANT_CONTACT_REDIRECT_URI'),
    //         'grant_type' => 'authorization_code',
    //         'client_id' => env('CONSTANT_CONTACT_API_KEY'),
    //         'client_secret' => env('CONSTANT_CONTACT_CLIENT_SECRET'),
    //     ]);
    //     $tokenData = $response->json();
    //     $accessToken = $tokenData['access_token'] ?? null;
    //     if (!$accessToken) {
    //         return response()->json(['error' => 'Access token not found', 'response' => $tokenData], 400);
    //     }

    //    Token::updateOrCreate(
    //         ['provider' => 'constant_contact'],
    //         [
    //             'access_token' => $tokenData['access_token'],
    //             'refresh_token' => $tokenData['refresh_token'] ?? '',
    //             'expires_in'   => now()->addSeconds($tokenData['expires_in']),
    //         ]
    //     );   
    //     // dd($tokenData);
    //     // return $tokenData['access_token'];
    //     return redirect()->route('e_blast.index')
    // ->with('success', 'Constant Contact connected successfully');

        
    // }


    public function testApi()
    {
        $token = $this->getValidAccessToken();

        if (!$token) {
            return response()->json(['error' => 'Unable to get valid token'], 401);
        }

        $response = Http::withToken($token)
            ->get('https://api.cc.email/v3/contacts');

        return response()->json($response->json());
    }


    private function getValidAccessToken()
    {
        $tokenRow = Token::where('provider', 'constant_contact')->first();

        if (!$tokenRow) return null;

        if (now()->lt($tokenRow->expires_at)) {
            return $tokenRow->access_token;
        }

        // Token expired — refresh it
        $response = Http::asForm()->post('https://authz.constantcontact.com/oauth2/default/v1/token', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $tokenRow->refresh_token,
            'client_id' => env('CONSTANT_CONTACT_API_KEY'),
            'client_secret' => env('CONSTANT_CONTACT_CLIENT_SECRET'),
        ]);

        $data = $response->json();

        if (!isset($data['access_token'])) {
            return null;
        }

        $tokenRow->update([
            'access_token' => $data['access_token'],
            'refresh_token' => $data['refresh_token'] ?? $tokenRow->refresh_token,
            'expires_at'   => now()->addSeconds($data['expires_in']),
        ]);

        return $data['access_token'];
    }

    public function sendCampaign($campaignId)
{

	$tokenRow = Token::where('provider', 'constant_contact')->first();	
    $token = $tokenRow->access_token;
	
    $listId = env('CONSTANT_CONTACT_LIST_ID'); 
	
   
    $resp = Http::withToken($token)
        ->get("https://api.cc.email/v3/emails/{$campaignId}");
    if ($resp->failed()) {
        return back()->with('error', 'Campaign not found.');
    }
    $campaign = $resp->json();

    
    $activityId = collect($campaign['campaign_activities'] ?? [])
        ->firstWhere('role', 'primary_email')['campaign_activity_id'] ?? null;
    if (!$activityId) {
        return back()->with('error', 'Primary email activity not found.');
    }

$update = Http::withToken($token)
        ->put("https://api.cc.email/v3/emails/activities/{$activityId}", [
            'campaign_activity_id' => $activityId,
            'campaign_id' => $campaignId,
            'role' => 'primary_email',
            'contact_list_ids' => [$listId],
            
            
            'subject' => $campaign['campaign_activities'][0]['subject'] ?? 'Subject',
            'html_content' => $campaign['campaign_activities'][0]['html_content'] ?? '<p>Your email body</p>',
			'physical_address_in_footer' => [
            'address_line1'    => '123 Main Street',
            'address_line2'    => 'Unit 1',
            'address_optional' => 'Near Office Block',
            'city'             => 'New York',
            'state_code'       => 'NY',
            'state_name'       => 'New York',
            'country_code'     => 'US',
            'country_name'     => 'United States',
            'organization_name'=> 'DigitalGrowthus LLC',
            'postal_code'      => '10001'
        ],
            'format_type' => 5,
            'current_status' => 'DRAFT'
			
			
			
        ]);
    if ($update->failed()) {
        return back()->with('error', 'Failed to update campaign activity.');
    }
    // STEP 3: Update the activity (PUT)
    
 // STEP 4: Schedule to send immediately (or in future)
    $schedule = Http::withToken($token)
        ->post("https://api.cc.email/v3/emails/activities/{$activityId}/schedules", [
            'scheduled_date' => now()->addMinutes(1)->toIso8601String() // "0" indicates immediate send :contentReference[oaicite:0]{index=0}
        ]);
    //  dd($schedule->successful());  
    if ($schedule->successful()) {
        return back()->with('success', 'Campaign sent successfully!');
    }

    return back()->with('error', 'Failed to schedule campaign: ' . json_encode($schedule->json()));
}

   public function markCampaignReady($campaignId)
{
    $token = env('CONSTANT_CONTACT_ACCESS_TOKEN');
    
    // Simply update campaign status to READY - user can send manually from dashboard
    $updateUrl = "https://api.cc.email/v3/emails/{$campaignId}";
    
    $updateData = [
        'status' => 'READY'
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $updateUrl);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($updateData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer {$token}",
        "Content-Type: application/json",
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if (in_array($httpCode, [200, 204])) {
        return redirect()->back()->with('success', 'Campaign marked as READY! You can now send it from your Constant Contact dashboard.');
    } else {
        return redirect()->back()->with('error', 'Failed to update campaign status.');
    }
}

    // Step 3: Send Campaign
    
public function sendCampaign____($campaignId)
{
    $token = env('CONSTANT_CONTACT_ACCESS_TOKEN');
    
    // Debug 1: Check if campaign exists and get details
    $campaignUrl = "https://api.cc.email/v3/emails/{$campaignId}";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $campaignUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer {$token}",
        "Content-Type: application/json",
    ]);
    
    $campaignResponse = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    dd([
        'campaign_id' => $campaignId,
        'campaign_url' => $campaignUrl,
        'http_code' => $httpCode,
        'campaign_response' => json_decode($campaignResponse, true),
        'raw_response' => $campaignResponse
    ]);
    
    if ($httpCode !== 200) {
        return redirect()->back()->with('error', 'Campaign not found. HTTP Code: ' . $httpCode);
    }
    
    $campaign = json_decode($campaignResponse, true);
    
    // Debug 2: Try different endpoints based on Constant Contact documentation
    
    // Option 1: Try activities endpoint (for sending)
    $activitiesUrl = "https://api.cc.email/v3/activities/email_campaign_sends";
    
    $postData = [
        'campaign_id' => $campaignId,
        'send_date' => now()->addMinutes(10)->toISOString() // 10 minutes from now
    ];
    
    $sendCh = curl_init();
    curl_setopt($sendCh, CURLOPT_URL, $activitiesUrl);
    curl_setopt($sendCh, CURLOPT_POST, 1);
    curl_setopt($sendCh, CURLOPT_POSTFIELDS, json_encode($postData));
    curl_setopt($sendCh, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($sendCh, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer {$token}",
        "Content-Type: application/json",
    ]);
    
    $sendResponse = curl_exec($sendCh);
    $sendHttpCode = curl_getinfo($sendCh, CURLINFO_HTTP_CODE);
    curl_close($sendCh);
    
    dd([
        'activities_endpoint' => $activitiesUrl,
        'post_data' => $postData,
        'send_http_code' => $sendHttpCode,
        'send_response' => json_decode($sendResponse, true),
        'raw_send_response' => $sendResponse
    ]);
}

public function sendCampaign2($campaignId)
{
   $accessToken = env('CONSTANT_CONTACT_ACCESS_TOKEN');
    $listId = env('CONSTANT_CONTACT_LIST_ID');


    // 1. Get campaign
    $campaign = Http::withToken($accessToken)
    ->get("https://api.cc.email/v3/emails/{$campaignId}")
    ->json();

// 2. Extract primary activity
$activity = collect($campaign['campaign_activities'] ?? [])
    ->firstWhere('role', 'primary_email');

if (!$activity) {
    dd("Primary email activity not found.");
}

$activityId = $activity['campaign_activity_id'];

// 3. Update activity to READY
$update2 = Http::withToken($accessToken)
    ->put("https://api.cc.email/v3/emails/activities/{$activityId}", [
        "campaign_activity_id" => $activityId,
        "campaign_id" => $campaignId,
        "role" => "primary_email",
        "contact_list_ids" => [$listId],
       
        "subject" => "This is a subject",
        "html_content" => "<p>Hello, this is a test email.</p>",
        "current_status" => "READY"
    ]);

    $update = Http::withToken($accessToken)
    ->patch("https://api.cc.email/v3/email_campaign_activities/{$activityId}", [
        "current_status" => "READY"
    ]);
dd('Update response:', $update->status(), $update->json());
// Step 3: Ab usi ID ke sath scheduling try karo
$scheduleTime = Carbon::now()->addMinutes(1)->toIso8601String();
$scheduleResponse = Http::withToken($accessToken)
    ->post("https://api.cc.email/v3/emails/activities/{$activityId}/schedules", [
        'scheduled_time' => $scheduleTime,
    ]);
dd($scheduleResponse->body());  
    if ($schedule->failed()) {
        return back()->with('error', 'Schedule failed: ' . json_encode($schedule->json()));
    }

    return back()->with('success', 'Campaign scheduled successfully!');
}
public function show($id)
{
    $response = Http::withToken($this->accessToken)
        ->get("https://api.cc.email/v3/emails/{$id}");

    $campaign = $response->json();

    return view('admin.constantcontact.show', compact('campaign'));
}

public function syncUsersToConstantContact()
{
    set_time_limit(0);

    $tokenRow   = Token::where('provider', 'constant_contact')->first();
    $accessToken = $tokenRow->access_token;
    $listId     = env('CONSTANT_CONTACT_LIST_ID');

    if (empty($listId)) {
        \Log::error("❌ Constant Contact List ID missing");
        return back()->with('error', "Constant Contact List ID missing");
    }

    $users = User::all();
    $contacts = [];

    foreach ($users as $user) {
        $email = trim($user->email);
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            \Log::warning('Skipped invalid email', ['user_id' => $user->id, 'email' => $email]);
            continue;
        }
        $contacts[] = [
            'email' => $email,
            'first_name' => $user->first_name ?? '',
            'last_name'  => $user->last_name ?? '',
        ];
    }

    // Split contacts into batches of 500
    $chunks = array_chunk($contacts, 500);
    $batchNumber = 1;

    foreach ($chunks as $batch) {
        $payload = [
            'import_data' => $batch,
            'list_ids'    => [$listId],
        ];

        $response = Http::withToken($accessToken)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post('https://api.cc.email/v3/activities/contacts_json_import', $payload);

        if ($response->failed()) {
            \Log::error("❌ Batch Sync Failed", [
                'batch' => $batchNumber,
                'batch_size' => count($batch),
                'error' => $response->body()
            ]);
        } else {
            \Log::info("✅ Batch Sync Started", [
                'batch' => $batchNumber,
                'batch_size' => count($batch),
                'response' => $response->json()
            ]);
        }

        $batchNumber++;
        sleep(1); // API ko thoda rest dene ke liye (rate limit se bachne ke liye)
    }

    return back()->with('success', "Check Constant Contact after a few minutes.");
}


public function syncUsersToConstantContact_last()
{
    set_time_limit(0);

    $tokenRow   = Token::where('provider', 'constant_contact')->first();
    $accessToken = $tokenRow->access_token;
    $listId     = env('CONSTANT_CONTACT_LIST_ID');
    // dd($listId);
    if (empty($listId)) {
        \Log::error("❌ Constant Contact List ID missing");
        return back()->with('error', "Constant Contact List ID missing");
    }
    // dd($listId);
    $users = User::all();
    $contacts = [];

    foreach ($users as $user) {
        $email = trim($user->email);
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            \Log::warning('Skipped invalid email', ['user_id' => $user->id, 'email' => $email]);
            continue;
        }
        $contacts[] = [
            'email' => $email,
            'first_name' => $user->first_name ?? '',
            'last_name' => $user->last_name ?? '',
        ];
    }
//  dd($contacts);
    $payload = [
    'import_data' => $contacts,
    'list_ids' => [$listId],
];
    // dd($payload);
    $response = Http::withToken($accessToken)
    ->withHeaders(['Content-Type' => 'application/json'])
    ->post('https://api.cc.email/v3/activities/contacts_json_import', $payload);
        // dd($response->status()); 
    //    dd($response->body()); 
    if ($response->failed()) {
        \Log::error('❌ Bulk Sync Failed', [
            'error' => $response->body()
        ]);
        return back()->with('error', 'Bulk import failed. Check logs.'.$response->body());
    }

    \Log::info('✅ Bulk Sync Started', [
        'response' => $response->json()
    ]);

    return back()->with('success', "Check Constant Contact after a few minutes.");
}








public function syncUsersToConstantContact2()
{
    set_time_limit(0);
    $tokenRow = Token::where('provider', 'constant_contact')->first();
    $accessToken = $tokenRow->access_token;
    $listId = env('CONSTANT_CONTACT_LIST_ID'); // jo abhi mila hai
    
    // Fetch users in batches of 100 (adjust as needed)
    $chunkSize = 100;
    $totalUsers = User::count();
    $synced = 0;
    
     User::chunk($chunkSize, function ($users) use ($accessToken, $listId , $totalUsers, &$synced) {
        
        foreach ($users as $user) {
            $email = trim($user->email);
            
            // Skip invalid email addresses
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                \Log::warning('Skipped invalid email', ['user_id' => $user->id, 'email' => $email]);
                continue;
            }

            $data = [
                "email_address" => [
                    "address" => $email,
                    "permission_to_send" => "implicit"
                ],
                "first_name" => $user->first_name ?? '',
                "last_name" => $user->last_name ?? '',
                "list_memberships" => [$listId],
                "update_if_exists" => true,  // Update existing contacts
                "create_source" => "Account" // Source of creation
            ];

            // Send the request to Constant Contact
            $response = Http::withToken($accessToken)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post("https://api.cc.email/v3/contacts", $data);

            // If the request failed, log the error
            if ($response->failed()) {
                \Log::error('Contact Sync Failed', [
                    'user_id' => $user->id,
                    'email' => $email,
                    'error' => $response->body()
                ]);
            }
        }
    });

    return back()->with('success', "Users synced to Constant Contact list successfully.");
}



public function syncUsersToConstantContact_()
{
	$tokenRow = Token::where('provider', 'constant_contact')->first();
    $accessToken = $tokenRow->access_token;
    $listId = env('CONSTANT_CONTACT_LIST_ID'); // jo abhi mila hai
    // Database se 1000+ users fetch karna
    $users = \App\Models\User::all(); 
    // dd($listId);

            foreach ($users as $user) {
            $email = trim($user->email);
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                \Log::warning('Skipped invalid email', ['user_id'=>$user->id, 'email'=>$email]);
                continue;
            }

            $data = [
                "email_address" => [
                    "address" => $email,
                    "permission_to_send" => "implicit"
                ],
                "first_name" => $user->first_name ?? '',
                "last_name" => $user->last_name ?? '',
                "list_memberships" => [$listId],
                "update_if_exists" => true,
                "create_source" => "Account" 
            ];

            $response = Http::withToken($accessToken)
                ->withHeaders(['Content-Type'=>'application/json'])
                ->post("https://api.cc.email/v3/contacts", $data);
            // dd($response->body());
            if ($response->failed()) {
                \Log::error('Contact Sync Failed', ['user_id'=>$user->id, 'email'=>$email, 'error'=>$response->body()]);
            }
        }
// dd($data);
    return back()->with('success', '✅ All users synced to Constant Contact list successfully.');
}

public function refreshAccessToken()
    {
        $clientId = env('CONSTANT_CONTACT_API_KEY');
        $clientSecret = env('CONSTANT_CONTACT_CLIENT_SECRET');
        // dd($clientId);    
        // database से पुराना refresh token निकालो
        $tokenRow = Token::where('provider', 'constant_contact')->first();
        $refreshToken = $tokenRow->refresh_token;

        $response = Http::withBasicAuth($clientId, $clientSecret)
        ->timeout(30) // <-- 30 सेकंड timeout
        ->asForm()
        ->post('https://idfed.constantcontact.com/as/token.oauth2', [
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token',
        ]);

        if ($response->successful()) {
            $data = $response->json();

            // नया access_token और refresh_token save करो
            $tokenRow->update([
                'access_token' => $data['access_token'],
                'refresh_token' => $data['refresh_token'],
                'expires_in'   => now()->addSeconds($data['expires_in']),
            ]);

            return response()->json([
                'message' => 'Token refreshed successfully',
                'access_token' => $data['access_token'],
            ]);
        } else {
            return response()->json([
                'error' => 'Failed to refresh token',
                'details' => $response->body()
            ], 400);
        }
    }


}
