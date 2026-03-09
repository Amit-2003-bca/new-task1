<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\ConstantContactService;
use App\Helpers\ConstantContactHelper;
use App\Models\User;
use App\Models\Token;
use Carbon\Carbon;

class E_BlastController extends Controller
{

     private $ccService;

    public function __construct(ConstantContactService $ccService)
    {
        $this->ccService = $ccService;
        $this->middleware('permission:e-blast-view', ['only' => ['index']]);
    }

    public function addSubscriber(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string'
        ]);

        try {
            $this->ccService->addSubscriber($request->email, $request->first_name, $request->last_name);
            return response()->json(['success' => true, 'message' => 'Subscriber added successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function sendBlast(Request $request)
    {
        $request->validate([
            'subject' => 'required|string',
            'html_content' => 'required|string',
        ]);

        try {
            $this->ccService->sendBlast($request->subject, $request->html_content);
            return response()->json(['success' => true, 'message' => 'Email blast sent successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    	public function index(Request $request)
{
    $tokenRow = Token::where('provider', 'constant_contact')->first();
    $currentDate = Carbon::now();
    $expirationDate = $tokenRow ? Carbon::parse($tokenRow->expires_in) : null;

    // Agar token hai aur expire ho gaya hai
    if ($tokenRow && $currentDate->gt($expirationDate)) {
        $refreshUrl = "https://authz.constantcontact.com/oauth2/default/v1/token";

        $postFields = [
            'grant_type' => 'refresh_token',
            'refresh_token' => $tokenRow->refresh_token,
            'client_id' => env('CONSTANT_CONTACT_API_KEY'),
            'client_secret' => env('CONSTANT_CONTACT_CLIENT_SECRET'),
        ];

        $new_ch = curl_init();
        curl_setopt($new_ch, CURLOPT_URL, $refreshUrl);
        curl_setopt($new_ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($new_ch, CURLOPT_POST, 1);
        curl_setopt($new_ch, CURLOPT_POSTFIELDS, http_build_query($postFields));
        curl_setopt($new_ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/x-www-form-urlencoded"
        ]);

        $response = curl_exec($new_ch);
        curl_close($new_ch);

        $newTokenData = json_decode($response, true);

        if (isset($newTokenData['access_token'])) {
            // Token successfully refreshed
            $newAccessToken = $newTokenData['access_token'];
            $newExpiresIn = Carbon::now()->addSeconds($newTokenData['expires_in']);
            $newRefreshToken = $newTokenData['refresh_token'] ?? $tokenRow->refresh_token;

            $tokenRow->update([
                'access_token' => $newAccessToken,
                'expires_in' => $newExpiresIn,
                'refresh_token' => $newRefreshToken,
            ]);
        } else {
            // ❌ Refresh token failed → Need to re-authorize
            $clientId = env('CONSTANT_CONTACT_API_KEY');
            $redirectUri = urlencode(env('CONSTANT_CONTACT_REDIRECT_URI'));
            $authUrl = "https://authz.constantcontact.com/oauth2/default/v1/authorize"
                . "?client_id={$clientId}"
                . "&response_type=code"
                . "&redirect_uri={$redirectUri}"
                . "&scope=contact_data+campaign_data+offline_access";

            return redirect($authUrl);
        }
    }

    $token = $tokenRow->access_token ?? '';

    // Agar token hi nahi hai toh direct auth url bhej do
    if (empty($token)) {
        $clientId = env('CONSTANT_CONTACT_API_KEY');
        $redirectUri = urlencode(env('CONSTANT_CONTACT_REDIRECT_URI'));
        $authUrl = "https://authz.constantcontact.com/oauth2/default/v1/authorize"
            . "?client_id={$clientId}"
            . "&response_type=code"
            . "&redirect_uri={$redirectUri}"
            . "&scope=contact_data+campaign_data+offline_access";

        return redirect($authUrl);
    }

    // -------- Campaigns aur Lists fetch --------
    $url = "https://api.cc.email/v3/emails";
    $user_list_url = "https://api.cc.email/v3/contact_lists";

    $user_list_ch = curl_init();
    curl_setopt($user_list_ch, CURLOPT_URL, $user_list_url);
    curl_setopt($user_list_ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($user_list_ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer {$token}",
        "Content-Type: application/json",
    ]);
    $user_list_response = curl_exec($user_list_ch);
    curl_close($user_list_ch);

    $lists = json_decode($user_list_response, true);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer {$token}",
        "Content-Type: application/json",
    ]);
    $response = curl_exec($ch);
    curl_close($ch);

    $campaigns = json_decode($response, true);

    return view('admin.e_blast.index', [
        'lists' => $lists['lists'] ?? [],
        'campaigns' => $campaigns['campaigns'] ?? [],
    ]);
}

    public function index_old()
        {
            $tokenRow = Token::where('provider', 'constant_contact')->first();
            $currentDate = Carbon::now(); // Get the current date/time
        $expirationDate = Carbon::parse($tokenRow->expires_in); // Parse the expiration date
       
        if ($currentDate->gt($expirationDate ?? '')) {
            // Token has expired, refresh it
            $refreshUrl = "https://api.cc.email/v3/oauth2/token";
            
            // Prepare the data to refresh the token
            $postFields = [
                'grant_type' => 'refresh_token',
                'refresh_token' => $tokenRow->refresh_token,
                'client_id' => env('CONSTANT_CONTACT_API_KEY'),  // Replace with your client ID
                'client_secret' => env('CONSTANT_CONTACT_CLIENT_SECRET'),  // Replace with your client secret
            ];
            // dd($postFields);
            // Make the request to refresh the token
            $new_ch = curl_init();
            curl_setopt($new_ch, CURLOPT_URL, $refreshUrl);
            curl_setopt($new_ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($new_ch, CURLOPT_POST, 1);
            curl_setopt($new_ch, CURLOPT_POSTFIELDS, http_build_query($postFields));
            
            $response = curl_exec($new_ch);
            curl_close($new_ch);
            // dd($response);
            $newTokenData = json_decode($response, true);
            
            // If the response contains the new access token
            if (isset($newTokenData['access_token'])) {
                // Successfully refreshed the token
                $newAccessToken = $newTokenData['access_token'];
                $newExpiresIn = Carbon::now()->addSeconds($newTokenData['expires_in']);
                $newRefreshToken = $newTokenData['refresh_token'] ?? $tokenRow->refresh_token;
                
                // Update the token in the database
                $tokenRow->update([
                    'access_token' => $newAccessToken,
                    'expires_in' => $newExpiresIn,
                    'refresh_token' => $newRefreshToken,
                ]);
            } else {
                // Handle error: Failed to refresh token
                // You might want to log this or throw an exception
                Log::error("Error refreshing token", ['response' => $newTokenData]);
                // You can also show a custom error message or redirect the user
                return response()->json(['error' => 'Failed to refresh token'], 500);
            }
        }
            $token = $tokenRow->access_token ?? '';
           
            
            //  dd($token);
            $url = "https://api.cc.email/v3/emails";
            $user_list_url = "https://api.cc.email/v3/contact_lists";

            // dd($token);

            $user_list_ch = curl_init();
            curl_setopt($user_list_ch, CURLOPT_URL, $user_list_url);
            curl_setopt($user_list_ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($user_list_ch, CURLOPT_HTTPHEADER, [
                "Authorization: Bearer {$token}",
                "Content-Type: application/json",
            ]);

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Authorization: Bearer {$token}",
                "Content-Type: application/json",
            ]);


            $user_list_response = curl_exec($user_list_ch);
            curl_close($user_list_ch);

            $lists = json_decode($user_list_response, true);

            $response = curl_exec($ch);
            curl_close($ch);
            $campaigns = json_decode($response, true);
            //dd($campaigns);
            // dd($templates);
            return view('admin.e_blast.index', [
            'lists' => $lists['lists'] ?? [],
            'campaigns' => $campaigns['campaigns'] ?? [],
        ]);
            
        }


    public function syncUsersToConstantContact_old()
{
    dd('ok');
    $tokenRow = Token::where('provider', 'constant_contact')->first();
    $accessToken = $tokenRow->access_token;
   
    $listId = env('CONSTANT_CONTACT_LIST_ID'); // jo abhi mila hai

    // Database se 1000+ users fetch karna
    
    $users = User::all(); 

    foreach ($users as $user) {
        $data = [
            "email_address" => [
                "address" => $user->email,
                "permission_to_send" => "implicit" // ya explicit agar opt-in karwaye ho
            ],
            "first_name" => $user->first_name ?? '',
            "last_name" => $user->last_name ?? '',
            "list_memberships" => [$listId],
        ];

        $response = Http::withToken($accessToken)
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->post("https://api.cc.email/v3/contacts/sign_up_form", $data);

        if ($response->failed()) {
            \Log::error('Contact Sync Failed', [
                'user_id' => $user->id,
                'error' => $response->body()
            ]);
        }
    }

    return back()->with('success', '✅ All users synced to Constant Contact list successfully.');
}




      
}
