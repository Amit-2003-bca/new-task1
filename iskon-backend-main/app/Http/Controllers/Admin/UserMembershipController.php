<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserMembership;
use App\Models\MembershipHistory;
use App\Models\AltContactInfo;
use App\Models\PaymentHistory;
use App\Models\Transactions;
use App\Models\Admin\EventOrder;
use App\Models\User;
use App\Models\Admin\Subscription;
use App\Models\OrderItem;
use DB;
use Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\MembershipPurchasedMail;
use App\Mail\SecondaryMembershipMail;
use App\Mail\MembershipCreatedMail;
use App\Models\Surname;
use App\Models\MemberSettings;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Validation\Rule;

class UserMembershipController extends Controller
{
    
     function __construct()
    {
        
        // Custome
        $this->middleware('permission:member-user-payment-history-view', ['only' => ['getPayment']]);
        $this->middleware('permission:users-view', ['only' => ['getNormalUsers']]);

        
    }
    
    public function getPayment(Request $request){
        

        $query  = PaymentHistory::with(['user', 'plan','member_user'])
            ->select('id', 'user_id', 'membership_plan_id', 'payment_gateway', 'transaction_id',
            'card_number','check_number', 'currency', 'status', 'paid_at',
            'amount as total_payment','check_date','check_amount','toward_donation','toward_event',
            'toward_store','miscellaneous','cash_amount','card_amount','notes','last_update');

              if ($request->filled('search')) {
        $search = $request->search;
        $query->whereHas('user', function($q) use ($search) {
            // split search by space
            $terms = explode(' ', $search);

            foreach ($terms as $term) {
                $q->where(function($q2) use ($term){
                    $q2->where('first_name', 'LIKE', "%{$term}%")
                       ->orWhere('last_name', 'LIKE', "%{$term}%");
                });
            }
        });
    }

      if ($request->filled('membership_plan_id')) {
        $query->where('membership_plan_id', $request->membership_plan_id);
    }
    // 🔹 Filter by payment_gateway (optional)
    if ($request->filled('payment_gateway')) {
        $query->where('payment_gateway', $request->payment_gateway);
    }

           $perPage = $request->input('per_page', 10); // default 10
    $payments = $query->orderBy('paid_at', 'desc')
                      ->paginate($perPage)
                      ->appends($request->query());
    //    dd($payments);
      $membershipPlans = Subscription::orderBy('name')->get();
        return view('admin.payment_history.index',compact('payments','membershipPlans'));
    }

    public function exportPaymentHistory(Request $request)
{
    $query  = PaymentHistory::with(['user', 'plan'])
        ->select('user_id', 'membership_plan_id','payment_gateway','paypal_order_id',
        'transaction_id','card_number','check_number','currency','status','paid_at',
        'amount as total_payment','check_date','check_amount','toward_donation','toward_event',
        'toward_store','miscellaneous','cash_amount','card_amount','notes');
        if ($request->filled('search')) {
        $search = $request->search;
        $query->whereHas('user', function($q) use ($search) {
            $terms = explode(' ', $search);
            foreach ($terms as $term) {
                $q->where(function($q2) use ($term){
                    $q2->where('first_name', 'LIKE', "%{$term}%")
                       ->orWhere('last_name', 'LIKE', "%{$term}%");
                });
            }
        });
    }

    if ($request->filled('payment_gateway')) {
        $query->where('payment_gateway', $request->payment_gateway);
    }

    if ($request->filled('membership_plan_id')) {
        $query->where('membership_plan_id', $request->membership_plan_id);
    }

    $payments = $query->orderBy('paid_at', 'desc')->get();
    $response = new StreamedResponse(function() use ($payments) {
        $handle = fopen('php://output', 'w');

        // CSV header
        fputcsv($handle, [
            'User Name',
            'User Email',
            'Membership Plan',
            'Membership price ($)',
            'Paypal Prder ID',
            'Payment Method',
            'Transaction ID',
            'Card Number',
            'Check Number',
            'Address',
            'Payment Date',
            'Status',
            'Check Date',
            'Check Amount ($)',
            'Cash Amount ($)',
            'Card Amount ($)',
            'Toward Donation ($)',
            'Toward Event ($)',
            'Toward Store ($)',
            'Miscellaneous ($)',
            'Notes'
        ]);

        
        foreach ($payments as $payment) {
            $userName = $payment->user ? $payment->user->prefix.' '.$payment->user->first_name.' '.$payment->user->last_name : ' ';
            $userEmail = $payment->user ? $payment->user->email : ' ';
            $planName = $payment->plan->name ?? ' ';
            $address = $payment->user ? $payment->user->address.','.$payment->user->address2.','.$payment->user->city.','.$payment->user->state : ' ';
            $date = $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('m-d-Y') : '';
            $check_date = $payment->check_date ? \Carbon\Carbon::parse($payment->check_date)->format('m-d-Y') : '';

            fputcsv($handle, [
                $userName,
                $userEmail,
                $planName,
                '$' . number_format($payment->total_payment, 2),
                $payment->paypal_order_id ?? ' ',
                $payment->payment_gateway ?? ' ',
                $payment->transaction_id ?? ' ',
                $payment->card_number ?? ' ',
                $payment->check_number ?? ' ',
                $address,
                $date,
                $payment->status ?? ' ',
                $check_date ?? ' ',
                $payment->check_amount ?? ' ',
                $payment->cash_amount ?? ' ',
                $payment->card_amount ?? ' ',
                $payment->toward_donation ?? ' ',
                $payment->toward_event ?? ' ',
                $payment->toward_store ?? ' ',
                $payment->miscellaneous ?? ' ',
                $payment->notes ?? ' ',
            ]);
        }

        fclose($handle);
    });

    $fileName = 'payment_history_' . date('Y-m-d_H-i-s') . '.csv';

    $response->headers->set('Content-Type', 'text/csv');
    $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');

    return $response;
}

		public function getNormalUsers(Request $request)
		{
			$query = User::query()->with([
                'memberships',
            ]);

             if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('last_name', 'like', "%{$search}%")
                    // ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
                    // ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"]);
                });
            }

			if ($request->filled('from_date')) {
				$query->whereDate('created_at', '>=', $request->from_date);
			}

			if ($request->filled('to_date')) {
				$query->whereDate('created_at', '<=', $request->to_date);
			}
            $perPage = $request->input('per_page', 10);
			// $users = $query->latest()->paginate($perPage);
            $users = $query->orderByDesc('updated_at')->paginate($perPage)->appends($request->all());
            
			return view('admin.user.normal_user', compact('users','perPage'));
		}
	
	public function showUserDetails($id)
{
    $user = User::with('memberships.plan','memberships.paymentHistories','parentUser')->findOrFail($id);
    return response()->json($user); // return as JSON
}

	
	public function updateContactInfo(Request $request)
{
    try {
        // Step 1: Validate input
        $validatedData = $request->validate([
            'address'       => 'nullable|string',
            'address2'      => 'nullable',
            'mobile_number' => 'nullable',
            'cell_phone'    => 'nullable',
            'int_phone'     => 'nullable',
            'city'          => 'nullable|string',
            'preferred'     => 'nullable|string',
            'state'         => 'nullable|string',
            'postal_code'   => 'nullable',
            'email'         => 'nullable|email',
            'website'       => 'nullable|string',
            'country'       => 'nullable|string',
        ]);

        // Step 2: Get authenticated user
        $userId = auth()->id();

        if (!$userId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized access. Please log in.',
            ], 401);
        }

        // Step 3: Find user
        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found.',
            ], 404);
        }

        // Step 4: Update contact info
        $user->update($validatedData);

        return response()->json([
            'status' => 'success',
            'message' => 'Contact Info updated successfully.',
            'data' => $user,
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Validation failed.',
            'errors' => $e->errors(),
        ], 422);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'An unexpected error occurred.',
            'error' => $e->getMessage(), // Optional: remove in production
        ], 500);
    }
}
	
	
	public function updateLoginName(Request $request)
{
    try {
        // Step 1: Validate input
        $validatedData = $request->validate([
            'username'       => 'nullable|string',
           
        ]);

        // Step 2: Get authenticated user
        $userId = auth()->id();

        if (!$userId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized access. Please log in.',
            ], 401);
        }

        // Step 3: Find user
        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found.',
            ], 404);
        }

        // Step 4: Update contact info
        $user->update($validatedData);

        return response()->json([
            'status' => 'success',
            'message' => 'Login Name updated successfully.',
            'data' => $user,
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Validation failed.',
            'errors' => $e->errors(),
        ], 422);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'An unexpected error occurred.',
            'error' => $e->getMessage(), // Optional: remove in production
        ], 500);
    }
}
	
	
	public function updatePassword(Request $request)
{
    try {
        // Validate only new password
        $validatedData = $request->validate([
            'new_password' => 'required|string|min:8',
        ]);

        // Get authenticated user
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized access. Please log in.',
            ], 401);
        }

        // Update new password (hashed)
        $user->password = Hash::make($validatedData['new_password']);
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Password updated successfully.',
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Validation failed.',
            'errors' => $e->errors(),
        ], 422);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'An unexpected error occurred.',
            'error' => $e->getMessage(),
        ], 500);
    }
}
	
	
	 public function storeSurnameInfo(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'surname' => 'required|string|max:255',
                'city' => 'nullable|string|max:255',
                'county' => 'nullable|string|max:255',
                'state' => 'nullable|string|max:255',
                'country' => 'nullable|string|max:255',
                'start_year' => 'nullable|integer',
                'end_year' => 'nullable|integer',
                'alt_spelling' => 'nullable|string|max:500',
                'commant' => 'nullable|string|max:500',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validator->errors()
                ], 422);
            }

           // $surname = Auth::user()->surnames()->create($validator->validated());
           $data = $validator->validated();
            $data['user_id'] = Auth::id();

            $surname = Surname::create($data);

            return response()->json([
                'status' => 'success',
                'message' => 'Surname added successfully',
                'data' => $surname
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong while storing surname',
                'error' => $e->getMessage()
            ], 500);
        }
    }
	
	public function updateSurnameInfo(Request $request, $id)
    {
        try {
            $surname = Auth::user()->surnames()->find($id);

            if (!$surname) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Surname not found'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'surname' => 'required|string|max:255',
                'city' => 'nullable|string|max:255',
                'county' => 'nullable|string|max:255',
                'state' => 'nullable|string|max:255',
                'country' => 'nullable|string|max:255',
                'start_year' => 'nullable|integer',
                'end_year' => 'nullable|integer',
                'alt_spelling' => 'nullable|string|max:255',
                'commant' => 'nullable|string|max:500',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $surname->update($validator->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Surname updated successfully',
                'data' => $surname
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update surname',
                'error' => $e->getMessage()
            ], 500);
        }
    }
	
	public function destroySurnameInfo($id)
    {
        //dd($id);
        try {
            $surname = Auth::user()->surnames()->find($id);

            if (!$surname) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Surname not found'
                ], 404);
            }

            $surname->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Surname deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete surname',
                'error' => $e->getMessage()
            ], 500);
        }
    }
	
	public function member_settings_store(Request $request)
	{
		
		try {
			// Step 1: Validate Input
			$validated = $request->validate([
				'general_notices'   => 'nullable|boolean',
				'event_reminders'   => 'nullable|boolean',
				'newsletters'       => 'nullable|boolean',
				'surname_inquiries' => 'nullable|boolean',
				'show_name'         => 'nullable|boolean',
				'address'           => 'nullable|boolean',
				'telephone'         => 'nullable|boolean',
				'email_address'     => 'nullable|boolean',
				'website'           => 'nullable|boolean',
				'photo'             => 'nullable|boolean',
			]);

			// Step 2: Get authenticated user ID
			$userId = auth()->id();
			
			if (!$userId) {
				return response()->json([
					'status' => 'error',
					'message' => 'Unauthorized. Please login first.'
				], 401);
			}

			// Step 3: Store or Update Settings
			$settings = MemberSettings::updateOrCreate(
				['user_id' => $userId],
				[
					 'general_notices'   => $request->boolean('general_notices'),
						'event_reminders'   => $request->boolean('event_reminders'),
						'newsletters'       => $request->boolean('newsletters'),
						'surname_inquiries' => $request->boolean('surname_inquiries'),
						'show_name'         => $request->boolean('show_name'),
						'address'           => $request->boolean('address'),
						'telephone'         => $request->boolean('telephone'),
						'email_address'     => $request->boolean('email_address'),
						'website'           => $request->boolean('website'),
						'photo'             => $request->boolean('photo'),
				]
			);

			return response()->json([
				'status' => 'success',
				'message' => 'Settings saved successfully.',
				'data' => $settings
			], 200);

		} catch (\Illuminate\Validation\ValidationException $e) {
			// Step 4A: Handle Validation Errors
			return response()->json([
				'status' => 'error',
				'message' => 'Validation failed.',
				'errors' => $e->errors()
			], 422);

		} catch (\Exception $e) {
			// Step 4B: Handle Any Other Errors
			return response()->json([
				'status' => 'error',
				'message' => 'Something went wrong.',
				'error' => $e->getMessage()
			], 500);
		}
	}
	
	public function exportCSV()
	{
		$users = \App\Models\User::all();

		$filename = "users.csv";
		$headers = [
			"Content-type" => "text/csv",
			"Content-Disposition" => "attachment; filename=$filename",
			"Pragma" => "no-cache",
			"Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
			"Expires" => "0"
		];

		$columns = [
			'id', 'prefix', 'preferred_name', 'middle', 'maiden_name', 'use_maiden', 'suffix',
			'dob', 'dobMonth', 'dobYear', 'first_name', 'last_name', 'company', 'email', 'username',
			'mobile_number', 'int_phone', 'cell_phone', 'preferred', 'website', 'address', 'address2',
			'postal_code', 'state', 'city', 'country', 'user_type',
			'avatar'
		];

		$callback = function () use ($users, $columns) {
			$file = fopen('php://output', 'w');
			fputcsv($file, $columns); // CSV headings

			foreach ($users as $user) {
				$row = [];
				foreach ($columns as $column) {
					$row[] = $user->$column ?? ''; // Null ko empty string
				}
				fputcsv($file, $row);
			}

			fclose($file);
		};

		return response()->stream($callback, 200, $headers);
	}
	
	public function importCsv2(Request $request)
{
    $request->validate([
        'csv_file' => 'required|mimes:csv,txt|max:2048',
    ]);

    $file = $request->file('csv_file');
    $csvData = file_get_contents($file->getRealPath());
    $rows = array_map('str_getcsv', explode("\n", $csvData));
    $header = array_map('trim', $rows[0]);

    unset($rows[0]); // Remove header

		 $imported = 0;
    foreach ($rows as $row) {
        if (count($row) < count($header)) {
            continue; // skip invalid rows
        }

        $data = array_combine($header, $row);

        // Example fields - match with your table
        User::create([
            'first_name' => $data['first_name'] ?? null,
            'last_name' => $data['last_name'] ?? null,
            'email' => $data['email'] ?? '',
            'username' => $data['username'] ?? '',
            'mobile_number' => $data['mobile_number'] ?? null,
            'password' => Hash::make('password'), // Optional
        ]);
    }

    return back()->with('success', 'Users imported successfully!');
}
	
	public function importCsvUpdate(Request $request)
{
    $request->validate([
        'csv_file' => 'required|mimes:csv,txt,xlsx',
    ]);

    $file = $request->file('csv_file');
    $csvData = file_get_contents($file->getRealPath());
    $rows = array_map('str_getcsv', explode("\n", $csvData));
    $header = array_map('trim', $rows[0]);
    unset($rows[0]); // remove header

    $updated = 0;

    foreach ($rows as $row) {
		if (empty(array_filter($row))) {
            break;
        }
        
        if (count($row) < count($header)) continue;

        $data = array_combine($header, $row);

        if (empty($data['username'])) continue;

        $user = User::where('username', trim($data['username']))->first();

        if ($user) {
            $user->update([
                //'no_of_login' => $this->parseDate($data['no_of_login']),
				//'last_login_at' => $this->parseDate($data['last_login_at']),
				'no_of_login' => $data['no_of_login'],
				//'last_updated_by' => $data['last_updated_by'],
				//'last_updated_at' => $this->parseDate($data['last_updated_at']),
            ]);
            $updated++;
        }
    }

    return back()->with('success', "$updated users' created_at updated successfully.");
}
	
	public function importCsv(Request $request)
{
    $request->validate([
        'csv_file' => 'required|mimes:csv,txt,xlsx',
    ]);

    $file = $request->file('csv_file');
    $csvData = file_get_contents($file->getRealPath());
    $rows = array_map('str_getcsv', explode("\n", $csvData));
    $header = array_map('trim', $rows[0]);
    unset($rows[0]); // Remove header row

    $imported = 0;
    foreach ($rows as $index =>  $row) {
        if (empty(array_filter($row))) {
            break;
        }
        if (count($row) < count($header)) continue;

        $data = array_combine($header, $row);
		//dd($index);
		 // Email generate if missing
    if (empty($data['email'])) {
        $data['email'] = 'example' . rand(100000, 999999) . '@gmail.com';
    }

    // Username generate if missing
    if (empty($data['username'])) {
        // Keep trying until a unique username is found
        do {
            $data['username'] = 'example' . rand(100000, 999999);
            $usernameExists = User::where('username', $data['username'])->exists();
        } while ($usernameExists);
    } else {
        // If username provided, check uniqueness
        if (User::where('username', $data['username'])->exists()) continue; // Skip if username duplicate
    }

    // Final safeguard
    if (empty($data['username'])) continue;

        User::create([
            'prefix' => $data['prefix'] ?? null,
            'preferred_name' => $data['preferred_name'] ?? null,
            'middle' => $data['middle'] ?? null,
            'maiden_name' => $data['maiden_name'] ?? null,
            'use_maiden' => $data['use_maiden'] ?? null,
            'suffix' => $data['suffix'] ?? null,
            'dob' => $data['dob'] ?? null,
            'address2' => $data['address2'] ?? null,
            'postal_code' => $data['postal_code'] ?? null,
            'cell_phone' => $data['cell_phone'] ?? null,
            'int_phone' => $data['int_phone'] ?? null,
            'preferred' => $data['preferred'] ?? null,
            'website' => $data['website'] ?? null,
            'first_name' => $data['first_name'] ?? null,
            'last_name' => $data['last_name'] ?? null,
            'company' => $data['company'] ?? null,
            'email' => $data['email'] ?? null,
            'username' => $data['username'] ?? null,
            'mobile_number' => $data['mobile_number'] ?? null,
            'email_verified_at' => $this->parseDate($data['email_verified_at'] ?? null),
            'password' => Hash::make('Scchs@12345'), // Default fallback
            'avatar' => $data['avatar'] ?? null,
            'address' => $data['address'] ?? null,
            'user_type' => $data['user_type'] ?? 'user',
            'state' => $data['state'] ?? null,
            'city' => $data['city'] ?? null,
            'status' => $data['status'] ?? 'unblock',
            'country' => $data['country'] ?? null,
            'remember_token' => $data['remember_token'] ?? null,
            'created_at' => $this->parseDate($data['created_at'] ?? now()),
            'updated_at' => $this->parseDate($data['updated_at'] ?? now()),
            //'deleted_at' => $this->parseDate($data['deleted_at'] ?? null),
            'dobMonth' => $data['dobMonth'] ?? null,
            'dobYear' => $data['dobYear'] ?? null,
        ]);

        $imported++;
    }

    return back()->with('success', "$imported users imported successfully.");
}

private function parseDate($value)
{
    if (empty($value)) return null;
    try {
        return Carbon::parse($value);
    } catch (\Exception $e) {
        return null;
    }
}

public function exportCSVMambership()
{
    $memberships = UserMembership::with(['user','plan'])->get(); // eager load user

    $filename = "member_user.csv";
    $headers = [
        "Content-type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
        "Pragma" => "no-cache",
        "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
        "Expires" => "0"
    ];

    // Updated columns (replace user_id with user_name)
    $columns = [
        'user_name', // custom field
        'email',
        'plan_name',
        'start_date',
        'end_date',
        'grace_end_date',
        'status',
        'payment_type',
        'created_at',
        'updated_at'
    ];

    $callback = function () use ($memberships, $columns) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $columns); // Write headers

        foreach ($memberships as $membership) {
            $row = [];

            foreach ($columns as $column) {
                if ($column === 'user_name') {
                    // Build full name from related user
                    $user = $membership->user;
                    $name = $user ? trim("{$user->prefix} {$user->first_name} {$user->last_name}") : '';
                    // $emial = $user->email;
                    $row[] = $name;
                    // $row[] = $emial;
                } elseif ($column === 'email') {
                    $row[] = $membership->user->email ?? '';
                } elseif ($column === 'plan_name') {
                    $row[] = $membership->plan->name ?? '';
                } else {
                    $row[] = $membership->$column ?? '';
                }
            }

            fputcsv($file, $row);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
	
	
	private function applyMembershipFilters($query, Request $request)
{
    $today = now();

    if ($request->filled('status')) {
        $status = $request->status;

        $query->where(function ($q) use ($status, $request, $today) {
            // if ($status === 'active') {
            //     $q->where(function ($sub) use ($today) {
            //         $sub->whereDate('end_date', '>', $today)
            //             ->orWhere(function ($grace) use ($today) {
            //                 $grace->whereDate('end_date', '<=', $today)
            //                       ->whereDate('grace_end_date', '>=', $today);
            //             });
            //     });
            // }
            if ($status === 'active') {
    $q->where(function ($sub) use ($today) {

        // ✅ Lifetime plan always active
        $sub->where(function ($life) {
            $life->where('membership_plan_id', 15)
                 ->whereNull('end_date');
        })

        // ✅ Normal active + grace
        ->orWhere(function ($normal) use ($today) {
            $normal->whereDate('end_date', '>', $today)
                   ->orWhere(function ($grace) use ($today) {
                       $grace->whereDate('end_date', '<=', $today)
                             ->whereDate('grace_end_date', '>=', $today);
                   });
        });

    });
}
             elseif ($status === 'renewal_due') {
                // Only in grace period
                $q->whereDate('end_date', '<=', $today)
                  ->whereDate('grace_end_date', '>=', $today);
            } elseif ($status === 'expiring_in_30_days') {
                // $q->whereDate('end_date', '=', $today->copy()->addDays(30));
                $startDate = $today;
             $endDate = $today->copy()->addDays(30);
            $q->whereBetween('end_date', [$startDate, $endDate]);
            }
			elseif ($status === 'past_due') {
                // Grace period expired
                $q->whereDate('grace_end_date', '<', $today)
                ->whereDate('grace_end_date', '>=', $today->copy()->subDays(60));
            }
            //  elseif ($status === 'current') {
            //     // Membership still valid
            //     $q->whereDate('end_date', '>', $today);
            // }

            elseif ($status === 'current') {
    $q->where(function ($sub) use ($today) {

        // ✅ Lifetime plan always current
        $sub->where(function ($life) {
            $life->where('membership_plan_id', 15)
                 ->whereNull('end_date');
        })

        // ✅ Normal current
        ->orWhere(function ($normal) use ($today) {
            $normal->whereDate('end_date', '>', $today);
        });

    });
}
             elseif ($status === 'expired_1y') {
                // Expired but within last 1 year
                $q->whereDate('grace_end_date', '<', $today)
                  ->whereDate('grace_end_date', '>=', $today->copy()->subYear());
            } elseif ($status === 'expired_gt_1y') {
                // Expired more than 1 year ago
                $q->whereDate('grace_end_date', '<', $today->copy()->subYear());
            } elseif ($status === 'new_pre_month') {
                $prevMonthStart = $today->copy()->subMonthNoOverflow()->startOfMonth();
                $prevMonthEnd = $today->copy()->subMonthNoOverflow()->endOfMonth();
                $q->whereBetween('joining_date', [$prevMonthStart, $prevMonthEnd]);
            } elseif ($status === 'new_number_days') {
                $days = $request->input('days', 7); // default = last 7 days
                $fromDate = $today->copy()->subDays($days);
                $q->whereDate('joining_date', '>=', $fromDate);
            } elseif ($status === 'renewed_pre_month') {
                $prevMonthStart = $today->copy()->subMonthNoOverflow()->startOfMonth();
                $prevMonthEnd = $today->copy()->subMonthNoOverflow()->endOfMonth();
                $q->whereBetween('renewal_date', [$prevMonthStart, $prevMonthEnd]);
            } elseif ($status === 'renewed_number_days') {
            // Renewed within last N days
            $days = $request->input('days', 7); // default 7 days
            $fromDate = $today->copy()->subDays($days);
            
            $q->whereDate('renewal_date', '>=', $fromDate);
        }elseif ($status === 'expiring_in_30_days') {
                // $targetDate = $today->copy()->addDays(30);
                // $q->whereDate('end_date', '=', $targetDate);
                $startDate = $today;
             $endDate = $today->copy()->addDays(30);
            $q->whereBetween('end_date', [$startDate, $endDate]);
            }elseif ($status === 'expiring_in_7_days') {
                $startDate = $today;
             $endDate = $today->copy()->addDays(7);
             $q->whereBetween('end_date', [$startDate, $endDate]);
            }elseif ($status === 'birthday_month') {
                $monthWithZero = now()->format('m');
                $monthWithoutZero = ltrim($monthWithZero, '0');

                $q->whereHas('user', function ($subQuery) use ($monthWithZero, $monthWithoutZero) {
                    $subQuery->where(function ($query) use ($monthWithZero, $monthWithoutZero) {
                        $query->where('dobMonth', $monthWithZero)
                              ->orWhere('dobMonth', $monthWithoutZero);
                    });
                });
            }
			elseif ($status === 'renewed_selected_date') {
                if ($request->filled('selected_date')) {
                    try {
                        $selectedDate = \Carbon\Carbon::createFromFormat('m/d/y', $request->selected_date)->startOfDay();
                        $q->whereDate('renewal_date', '>=', $selectedDate);
                    } catch (\Exception $e) {
                        // Optionally log error or ignore
                    }
                }
            }
        });
    }

    if ($request->filled('plan')) {
        $query->where('membership_plan_id', $request->plan);
    }

    // if ($request->member_type === 'parent') {
    //     $query->whereHas('user', function ($q) {
    //         $q->whereNull('parent_user_id');
    //     });
    // } elseif ($request->member_type === 'child') {
    //     $query->whereHas('user', function ($q) {
    //         $q->whereNotNull('parent_user_id');
    //     });
    // }

     if ($request->filled('member_type')) {
    if ($request->member_type === 'parent') {
        // Those users who have NO parent (means they purchased on their own)
        $query->whereHas('user', function ($q) {
            $q->where('type','=','Purchased');
        });
    } elseif ($request->member_type === 'child') {
        // Those users who have a parent (referred by someone)
        $query->whereHas('user', function ($q) {
            $q->where('type','=','Reference');
        });
    }
}

    // if ($request->filled('days')) {
    //     $query->where('created_at', '>=', now()->subDays($request->days));
    // }

    // if ($request->filled('selected_date')) {
    //     $query->whereDate('created_at', '>=', $request->selected_date);
    // }


    if ($request->filled('joining_date_from')) {
        try {
            $from = \Carbon\Carbon::createFromFormat('m-d-Y', $request->joining_date_from)->startOfDay();
             $query->where(function ($q) use ($from) {
            $q->whereDate('joining_date', '>=', $from)
              ->orWhere(function ($sub) use ($from) {
                  $sub->whereNull('joining_date')
                      ->whereDate('created_at', '>=', $from);
              });
        });
        } catch (\Exception $e) {
            dd("Invalid From Date Format: " . $request->joining_date_from);
        }
    }

    // ✅ New joining_date_to filter
    if ($request->filled('joining_date_to')) {
        try {
            $to = \Carbon\Carbon::createFromFormat('m-d-Y', $request->joining_date_to)->endOfDay();
            $query->where(function ($q) use ($to) {
            $q->whereDate('joining_date', '<=', $to)
              ->orWhere(function ($sub) use ($to) {
                  $sub->whereNull('joining_date')
                      ->whereDate('created_at', '<=', $to);
              });
        });
        } catch (\Exception $e) {
            dd("Invalid To Date Format: " . $request->joining_date_to);
        }
    }

    return $query;
}
	
	
	public function exportCSVMambershipSelected(Request $request)
{
    
    $fields = $request->input('fields', []);
    
    if (empty($fields)) {
        return redirect()->back()->with('error', 'Please select at least one field to export.');
    }

    // STEP 1: Base Query
    $query = UserMembership::with([
        'user', 'plan', 'user.parentUser','user.secondaryUsers', 'user.altContactInfos', 'paymentHistories'
    ]);
    
   
    // STEP 2: Apply filters only if filter inputs are present
   $hasFilter = collect(['plan', 'member_type', 'status', 'selected_date', 'days','joining_date_from','joining_date_to'])
    ->some(fn($field) => $request->has($field) && !empty(trim($request->input($field))));
//dd($hasFilter);
    if ($hasFilter) {
        $query = $this->applyMembershipFilters($query, $request);
    }

    $memberships = $query->get();

    // STEP 3: Filter paymentHistories by membership_plan_id
    $memberships->each(function ($membership) {
        $membership->paymentHistories = $membership->paymentHistories
            ->where('membership_plan_id', $membership->membership_plan_id)
            ->values();
    });

    // STEP 4: Prepare headers
    $filename = 'MembershipUsers_' . date('Y-m-d_H-i-s') . '.csv';
    $headers = [
        "Content-type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
        "Pragma" => "no-cache",
       
        "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
        "Expires" => "0"
    ];


    $fieldLabels = [
    'plan_status'       => 'Plan Status',
    'user_name'       => 'User Name',
    'first_name'      => 'First Name',
    'preferred_name'  => 'Preferred Name',
    'prefix'          => 'Prefix',
    'middle'          => 'Middle',
    'maiden_name'     => 'Maiden Name',
    'use_maiden'      => 'Use Maiden',
    'last_name'       => 'Last Name',
    'suffix'          => 'Suffix',
    'username'        => 'Username',
    'active'          => 'Active',
    'alt_address'     => 'Alt Address',
    'alt_address2'    => 'Alt Address 2',
    'alt_city'        => 'Alt City',
    'alt_state'       => 'Alt State',
    'alt_postal_code' => 'Alt Postal Code',
    'alt_country'     => 'Alt Country',
    'alt_email'       => 'Alt Email',
    'alt_phone'       => 'Alt Phone',
    'email'           => 'Email',
    'plan_name'       => 'Plan Name',
    'primary_member'       => 'Primary Member',
    'secondary_member' => 'Secondary Member',
    'renewal_date'    => 'Renewal Date',
    'allow_member'    => 'Allow Member',
    'life'            => 'Life',
    'date_paid'       => 'Date Paid',
    'payment_type'    => 'Payment Type',
    'join_date'       => 'Join Date',
    'start_date'       => 'Start Date',
    'expire_date'     => 'Expire Date',
    'acc_primary'     => 'Primary Account',
    'membership_tie_id' => 'Membership Tie ID',
    'membership_number' => 'Membership Number',
    'duration_days'   => 'Duration (Days)',
    'address'         => 'Address',
    'address2'        => 'Address 2',
    'city'            => 'City',
    'state'           => 'State',
    'postal_code'     => 'Postal Code',
    'country'         => 'Country',
    'mobile_number'      => 'Phone Number',
    'cell_phone'      => 'Cell Phone',
    'int_phone'       => 'International Phone',
    'dob'             => 'Date of Birth',
    'website'         => 'Website',
    'company'         => 'Company',
    'last_login_at'   => 'Last Login',
    'no_of_login'     => 'Login Count',
    'admin_notes'     => 'Admin Notes',
    'last_updated_by' => 'Last Updated By',
    'last_updated_at' => 'Last Updated At',
    'referred_by'     => 'Referred By',
    'is_deceased'     => 'Deceased',
    'notified_30days_at'     => 'Notified 30days Date',
    'notified_7days_at'     => 'Notified 7days Date',
    'notified_grace_at'     => 'Notified Grace Date',
];

// dd($memberships);
    // STEP 5: Export callback
 $callback = function () use ($memberships, $fields, $fieldLabels) {
       
        $file = fopen('php://output', 'w');
        $labels = array_map(fn($f) => $fieldLabels[$f] ?? ucfirst(str_replace('_', ' ', $f)), $fields);
         fputcsv($file, $labels);
        foreach ($memberships as $membership) {
            $row = [];

            foreach ($fields as $field) {
                switch ($field) {
                   
                    case 'secondary_member':
                   
                    if (!empty($membership->plan->name) && str_contains($membership->plan->name, 'Family')) {
                        if ($membership->user->secondaryUsers->isNotEmpty()) {
                            $names = $membership->user->secondaryUsers
                                ->map(fn($u) => $u->first_name . ' ' . $u->last_name)
                                ->join(', ');
                            $row[] = $names ?? '';
                        } else {
                            $row[] = '';
                        }
                    } else {
                        $row[] = ''; 
                    }
                    break;
                    case 'plan_status':
                    $row[] = $membership->plan_status;
                    break;
                    case 'user_name':
                        $row[] = $membership->user ? "{$membership->user->prefix} {$membership->user->first_name} {$membership->user->last_name}" : '';
                        break;
                    case 'first_name':
                        $row[] = $membership->user->first_name ?? '';
                        break;
                    case 'preferred_name':
                        $row[] = $membership->user->preferred_name ?? '';
                        break;
                    case 'prefix':
                        $row[] = $membership->user->prefix ?? '';
                        break;
                    case 'middle':
                        $row[] = $membership->user->middle ?? '';
                        break;
                    case 'maiden_name':
                        $row[] = $membership->user->maiden_name ?? '';
                        break;
                    case 'use_maiden':
                        $row[] = $membership->user->use_maiden ?? '';
                        break;
                    case 'last_name':
                        $row[] = $membership->user->last_name ?? '';
                        break;
                    case 'suffix':
                        $row[] = $membership->user->suffix ?? '';
                        break;
					case 'username':
                        $row[] = $membership->user->username ?? '';
                        break;	
                    case 'is_deceased':
                        $row[] = ($membership->is_deceased == 1) ? 'Yes' : 'No';
                        break;	    
                    case 'active':
                        // $row[] = $membership->user->active ? 'Yes' : 'No';
                         $isActive = true;
                        if ($membership->grace_end_date && \Carbon\Carbon::today()->gt(\Carbon\Carbon::parse($membership->grace_end_date))) {
                            $isActive = false;
                        }
                        $row[] = $isActive ? 'Yes' : 'No';
                        break;
                    case 'alt_address':
                        $row[] = optional($membership->user->altContactInfos->first())->address ?? '';
                        break;
                    case 'alt_address2':
                        $row[] = optional($membership->user->altContactInfos->first())->address2 ?? '';
                        break;
                    case 'alt_city':
                        $row[] = optional($membership->user->altContactInfos->first())->city ?? '';
                        break;
                    case 'alt_state':
                        $row[] = optional($membership->user->altContactInfos->first())->state ?? '';
                        break;
                    case 'alt_postal_code':
                        $row[] = optional($membership->user->altContactInfos->first())->postal_code ?? '';
                        break;
                    case 'alt_country':
                        $row[] = optional($membership->user->altContactInfos->first())->country ?? '';
                        break;
                    case 'alt_email':
                        $row[] = optional($membership->user->altContactInfos->first())->email ?? '';
                        break;
                    case 'alt_phone':
                        $row[] = optional($membership->user->altContactInfos->first())->phone ?? '';
                        break;
                    case 'email':
                        $row[] = $membership->user->email ?? '';
                        break;
                    case 'plan_name':
                        $row[] = $membership->plan->name ?? '';
                        break;
                    case 'renewal_date':
                        $row[] = $membership->renewal_date ? \Carbon\Carbon::parse($membership->renewal_date)->format('m-d-Y') : '';
                        break; 
                        
                        case 'notified_30days_at':
                        $row[] = $membership->notified_30days_at ? \Carbon\Carbon::parse($membership->notified_30days_at)->format('m-d-Y') : '';
                        break;

                        case 'notified_7days_at':
                        $row[] = $membership->notified_7days_at ? \Carbon\Carbon::parse($membership->notified_7days_at)->format('m-d-Y') : '';
                        break;

                        case 'notified_grace_at':
                        $row[] = $membership->notified_grace_at ? \Carbon\Carbon::parse($membership->notified_grace_at)->format('m-d-Y') : '';
                        break;
                    case 'allow_member':
                        $row[] = $membership->plan->allow_member ?? '';
                        break;
                      case 'life':
    $row[] = (isset($membership->plan->is_lifetime) && $membership->plan->is_lifetime == 1)
        ? 'Yes'
        : 'No';
    break;
                    case 'date_paid':
                        $latestPayment = $membership->paymentHistories->sortByDesc('paid_at')->first();
                        $row[] = $latestPayment ? \Carbon\Carbon::parse($latestPayment->paid_at)->format('m-d-Y') : '';
                        break;
                    case 'payment_type':
                        $row[] = $membership->payment_type ?? '';
                        break;
                    case 'join_date':
                        $row[] = $membership->joining_date ? \Carbon\Carbon::parse($membership->joining_date)->format('m-d-Y') : \Carbon\Carbon::parse($membership->created_at)->format('m-d-Y');
                        break;
                    case 'start_date':
                        $row[] = $membership->start_date ? \Carbon\Carbon::parse($membership->start_date)->format('m-d-Y') : '';
                        break;    
                    case 'expire_date':
                        $row[] = $membership->end_date ? \Carbon\Carbon::parse($membership->end_date)->format('m-d-Y') : '';
                        break;
                    case 'acc_primary':
                        $row[] = $membership->user->parent_user_id ? 'Yes' : 'No';
                        break;
                       
                    case 'primary_member':

                        $row[] = $membership->user->parent_user_id ? $membership->user->parentUser->first_name.' '.$membership->user->parentUser->last_name : 'Self';
                        break;
                         
                    case 'membership_tie_id':
                        $row[] = $membership->membership_tie_id ?? '';
                        break;
                    case 'membership_number':
                        $row[] = $membership->membership_number ?? '';
                        break;
                    case 'duration_days':
                        if ($membership->end_date) {
                            $today = \Carbon\Carbon::today();
                            $end = \Carbon\Carbon::parse($membership->end_date);
                            $row[] = $today->gt($end) ? '0' : $today->diffInDays($end);
                        } else {
                            $row[] = ' ';
                        }
                        break;
                    case 'address':
                        $row[] = $membership->user->address ?? '';
                        break;
                    case 'address2':
                        $row[] = $membership->user->address2 ?? '';
                        break;
                    case 'city':
                        $row[] = $membership->user->city ?? '';
                        break;
                    case 'state':
                        $row[] = $membership->user->state ?? '';
                        break;
                    case 'postal_code':
                        $row[] = $membership->user->postal_code ?? '';
                        break;
                    case 'country':
                        $row[] = $membership->user->country ?? '';
                        break;
                    case 'mobile_number':
                        $row[] = $membership->user->mobile_number ?? '';
                        break;    
                    case 'cell_phone':
                        $row[] = $membership->user->cell_phone ?? '';
                        break;
                    case 'int_phone':
                        $row[] = $membership->user->int_phone ?? '';
                        break;
                    case 'dob':
                        $row[] = $membership->user->dobMonth . '-' . $membership->user->dob . '-' . $membership->user->dobYear ?? '';
                        break;
                    case 'website':
                        $row[] = $membership->user->website ?? '';
                        break;
                    case 'company':
                        $row[] = $membership->user->company ?? '';
                        break;
                    case 'last_login_at':
                        $row[] = $membership->user->last_login_at ? \Carbon\Carbon::parse($membership->user->last_login_at)->format('m-d-Y') : '';
                        break; 
                    case 'no_of_login':
                        $row[] = $membership->user->no_of_login ?? '';
                        break;     
                    case 'admin_notes':
                        $row[] = $membership->user->admin_notes ?? '';
                        break; 
                    case 'last_updated_by':
                        $row[] = $membership->user->last_updated_by ?? '';
                        
                        break; 
                    case 'last_updated_at':
                        $row[] = $membership->user->last_updated_at ? \Carbon\Carbon::parse($membership->user->last_updated_at)->format('m-d-Y') : '';
                        break;             
                    case 'referred_by':
                        $row[] = $membership->user->parentUser
                            ? $membership->user->parentUser->first_name . ' ' . $membership->user->parentUser->last_name
                            : 'Self';
                        break;
                    default:
                        $row[] = $membership->$field ?? '';
                        break;
                }
            }

            fputcsv($file, $row);
        }

        fclose($file);
   
    };
    ob_end_clean();
    return response()->stream($callback, 200, $headers);
}



public function exportCSVMambershipSelected222(Request $request)
{
    
    $fields = $request->input('fields', []);
    
    if (empty($fields)) {
        return redirect()->back()->with('error', 'Please select at least one field to export.');
    }
	
	// STEP 1: BASE QUERY
    $query = UserMembership::with(['user', 'plan', 'user.parentUser', 'user.altContactInfos', 'paymentHistories']);
	 $query = $this->applyMembershipFilters($query, $request);
	
	$memberships = $query->get();
	
	
	  // STEP 2: APPLY FILTERS FROM REQUEST
   


    $memberships = UserMembership::with(['user', 'plan', 'user.parentUser','user.altContactInfos',
   'paymentHistories'
    ])->get();
    // dd($memberships);
    $memberships->each(function ($membership) {
    $membership->paymentHistories = $membership->paymentHistories
        ->where('membership_plan_id', $membership->membership_plan_id)
        ->values(); // reset indexes
});
// dd($memberships);
    $filename = "ExportUsers.csv";
    $headers = [
        "Content-type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
        "Pragma" => "no-cache",
        "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
        "Expires" => "0"
    ];

    $callback = function () use ($memberships, $fields) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $fields);

        foreach ($memberships as $membership) {
            $row = [];

            foreach ($fields as $field) {
                
                switch ($field) {
                    
                    case 'user_name':
                        $row[] = $membership->user ? "{$membership->user->prefix} {$membership->user->first_name} {$membership->user->last_name}" : '';
                        break;
                    case 'first_name':
                        $row[] = $membership->user ? "{$membership->user->first_name}" : '';
                        break;
                    case 'preferred_name':
                        $row[] = $membership->user ? "{$membership->user->preferred_name}" : '';
                        break;
                    case 'prefix':
                        $row[] = $membership->user ? "{$membership->user->prefix}" : '';
                        break;
                    
                    case 'middle':
                        $row[] = $membership->user ? "{$membership->user->middle}" : '';
                        break;
                    case 'maiden_name':
                        $row[] = $membership->user ? "{$membership->user->maiden_name}" : '';
                        break;
                    case 'use_maiden':
                        $row[] = $membership->user ? "{$membership->user->use_maiden}" : '';
                        break;
                    
                    case 'last_name':
                        $row[] = $membership->user ? "{$membership->user->last_name}" : '';
                        break;
                    case 'suffix':
                        $row[] = $membership->user ? "{$membership->user->suffix}" : '';
                        break;

                    case 'active':
                        $row[] = $membership->user ? "{$membership->user->suffix}" : '';
                        break;    
                    case 'alt_address':
                        // $row[] = $membership->user ? "{$membership->user->altContactInfos->address}" : '';
                        $row[] = optional($membership->user->altContactInfos->first())->address ?? '';
                        break;
                    case 'alt_address2':
                        // $row[] = $membership->user ? "{$membership->user->altContactInfos->address2}" : '';
                        $row[] = optional($membership->user->altContactInfos->first())->address2 ?? '';
                        break;
                    case 'alt_city':
                        // $row[] = $membership->user->altContactInfos ? "{$membership->user->altContactInfos->city}" : '';
                        $row[] = optional($membership->user->altContactInfos->first())->city ?? '';
                        break;  
                    case 'alt_state':
                        // $row[] = $membership->user->altContactInfos ? "{$membership->user->altContactInfos->state}" : '';
                        $row[] = optional($membership->user->altContactInfos->first())->state ?? '';
                        break;
                    case 'alt_postal_code':
                        // $row[] = $membership->user->altContactInfos ? "{$membership->user->altContactInfos->postal_code}" : '';
                        $row[] = optional($membership->user->altContactInfos->first())->postal_code ?? '';
                        break;
                    case 'alt_country':
                        // $row[] = $membership->user->altContactInfos ? "{$membership->user->altContactInfos->country}" : '';
                        $row[] = optional($membership->user->altContactInfos->first())->country ?? '';
                        break;
                    case 'alt_email':
                        // $row[] = $membership->user->altContactInfos ? "{$membership->user->altContactInfos->email}" : '';
                        $row[] = optional($membership->user->altContactInfos->first())->address ?? '';
                        break;
                    case 'alt_phone':
                        // $row[] = $membership->user->altContactInfos ? "{$membership->user->altContactInfos->phone}" : '';
                        $row[] = optional($membership->user->altContactInfos->first())->phone ?? '';
                        break;                                      
                    case 'email':
                        $row[] = $membership->user->email ?? '';
                        break;
                    case 'plan_name':
                        $row[] = $membership->plan->name ?? '';
                        break;
                    case 'allow_member':
                        $row[] = $membership->plan->allow_member ?? '';
                        break;
                    case 'life':
                        $row[] = $membership->plan->duration_days ?? '';
                        break;
                    case 'date_paid':
                        $latestPayment = $membership->paymentHistories->sortByDesc('paid_at')->first();
                        $row[] = $latestPayment ? \Carbon\Carbon::parse($latestPayment->paid_at)->format('m-d-Y') : '';
                        // $row[] = optional($membership->paymentHistories->sortByDesc('paid_at')->first())->paid_at ?? '';
                        break;
                    case 'payment_type':
                        $row[] = $membership->payment_type ?? '';
                        break; 
                    case 'expire_date':
                        $row[] = $membership->grace_end_date ? \Carbon\Carbon::parse($membership->grace_end_date)->format('m-d-Y') : '';                                             
                        break;
                    case 'acc_primary':
                        $row[] = $membership->parent_user_id  ? 'Yes' : 'No';                                            
                        break;
                    case 'membership_tie_id':
                        $row[] = $membership->membership_tie_id  ?? '';                                            
                        break;
                    case 'membership_number':
                        $row[] = $membership->membership_number  ?? '';                                            
                        break;
                    case 'duration_days':
                        if ($membership->end_date) {
                            $today = \Carbon\Carbon::today();
                            $end = \Carbon\Carbon::parse($membership->end_date);

                            if ($today->gt($end)) {
                                $row[] = '0';
                            } else {
                                $remainingDays = $today->diffInDays($end);
                                $row[] = "$remainingDays";
                            }
                        } else {
                            $row[] = ' ';
                        }
                        break;                         
                    case 'address':
                        $row[] = $membership->user->address ?? '';
                        break;
                    case 'address2':
                        $row[] = $membership->user->address2 ?? '';
                        break;
                    case 'city':
                        $row[] = $membership->user->city ?? '';
                        break;
                    case 'state':
                        $row[] = $membership->user->state ?? '';
                        break;
                    case 'postal_code':
                        $row[] = $membership->user->postal_code ?? '';
                        break;
                    case 'country':
                        $row[] = $membership->user->country ?? '';
                        break;
                    case 'cell_phone':
                        $row[] = $membership->user->cell_phone ?? '';
                        break;
                    case 'int_phone':
                        $row[] = $membership->user->int_phone ?? '';
                        break;
                    case 'dob':
                        $row[] = $membership->user->dobMonth.'-'.$membership->user->dob.'-'.$membership->user->dobYear ?? '';
                        break;    
                    case 'email':
                        $row[] = $membership->user->email ?? '';
                        break;
                    case 'website':
                        $row[] = $membership->user->website ?? '';
                        break;
                    case 'company':
                        $row[] = $membership->user->company ?? '';
                        break;        
                    case 'referred_by':
                        $row[] = $membership->user && $membership->user->parentUser
                            ? $membership->user->parentUser->first_name . ' ' . $membership->user->parentUser->last_name
                            : 'Self';
                        break;
                    default:
                        $row[] = $membership->$field ?? '';
                        break;
                }
            }

            fputcsv($file, $row);
        }

        fclose($file);
    };

    

    return response()->stream($callback, 200, $headers);
}

	// Normal User Export with select
private function safeFormatDate($date, $formatIn = null, $formatOut = 'm-d-Y')
{
    if (empty($date)) {
        return '';
    }

    try {
        if ($formatIn) {
            return \Carbon\Carbon::createFromFormat($formatIn, $date)->format($formatOut);
        }
        return \Carbon\Carbon::parse($date)->format($formatOut);
    } catch (\Exception $e) {
        return ''; // agar parse fail ho toh blank return karo
    }
}

    public function exportCSVUsersSelected(Request $request)
{
    $fields = $request->input('fields', []);
    if (empty($fields)) {
        return redirect()->back()->with('error', 'Please select at least one field to export.');
    }

    // Yahan date filter lagayenge
    $query = User::with(['altContactInfos','memberships.plan']);

    if ($request->filled('from_date')) {
        $from = Carbon::createFromFormat('m-d-Y', $request->from_date)->format('Y-m-d');
        $query->whereDate('created_at', '>=', $from);
    }

    if ($request->filled('to_date')) {
        $to = Carbon::createFromFormat('m-d-Y', $request->to_date)->format('Y-m-d');
        $query->whereDate('created_at', '<=', $to);
    }

    $memberships = $query->get();

    $filename = "ExportUsers.csv";
    $headers = [
        "Content-type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
        "Pragma" => "no-cache",
        "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
        "Expires" => "0"
    ];

    $fieldLabels = [
        'plan_name'       => 'Plan Name',
        'user_name'       => 'User Name',
        'first_name'      => 'First Name',
        'preferred_name'  => 'Preferred Name',
        'prefix'          => 'Prefix',
        'middle'          => 'Middle Name',
        'maiden_name'     => 'Maiden Name',
        'use_maiden'      => 'Use Maiden',
        'last_name'       => 'Last Name',
        'username'       => 'Username',
        'suffix'          => 'Suffix',
        'alt_address'     => 'Alt Address',
        'alt_address2'    => 'Alt Address 2',
        'alt_city'        => 'Alt City',
        'alt_state'       => 'Alt State',
        'alt_postal_code' => 'Alt Postal Code',
        'alt_country'     => 'Alt Country',
        'alt_email'       => 'Alt Email',
        'alt_phone'       => 'Alt Phone',
        'email'           => 'Email',
        'dob'             => 'Date of Birth',
        'plan_name'       => 'Plan Name',
        'allow_member'    => 'Allow Member',
        'life'            => 'Life',
        'join_date'       => 'Join Date',
        'payment_type'    => 'Payment Type',
        'expire_date'     => 'Expire Date',
        'acc_primary'     => 'Primary Account',
        'membership_tie_id' => 'Membership Tie ID',
        'membership_number' => 'Membership Number',
        'duration_days'   => 'Duration (Days)',
        'address'         => 'Address',
        'address2'        => 'Address 2',
        'city'            => 'City',
        'state'           => 'State',
        'postal_code'     => 'Postal Code',
        'country'         => 'Country',
        'mobile_number'      => 'Phone Number',
        'cell_phone'      => 'Cell Phone',
        'int_phone'       => 'International Phone',
        'website'         => 'Website',
        'company'         => 'Company',
        'referred_by'     => 'Referred By',
        'user_status'     => 'User Type'
    ];

     $callback = function () use ($memberships, $fields, $fieldLabels) {
        $file = fopen('php://output', 'w');
        $labels = array_map(fn($f) => $fieldLabels[$f] ?? ucfirst(str_replace('_', ' ', $f)), $fields);
        fputcsv($file, $labels);

        foreach ($memberships as $membership) {
            $row = [];

            foreach ($fields as $field) {
                switch ($field) {
                    case 'user_name':
                        $row[] = $membership ? "{$membership->prefix} {$membership->first_name} {$membership->last_name}" : '';
                        break;
                    case 'first_name':
                        $row[] = $membership->first_name ?? '';
                        break;
                    case 'preferred_name':
                        $row[] = $membership->preferred_name ?? '';
                        break;
                    case 'prefix':
                        $row[] = $membership->prefix ?? '';
                        break;
                    case 'middle':
                        $row[] = $membership->middle ?? '';
                        break;
                    case 'maiden_name':
                        $row[] = $membership->maiden_name ?? '';
                        break;
                    case 'use_maiden':
                        $row[] = $membership->use_maiden ?? '';
                        break;
                    case 'last_name':
                        $row[] = $membership->last_name ?? '';
                        break;
                    case 'username':
                        $row[] = $membership->username ?? '';
                        break;    
                    case 'suffix':
                        $row[] = $membership->suffix ?? '';
                        break;
                    case 'alt_address':
                        $row[] = optional($membership->altContactInfos->first())->address ?? '';
                        break;
                    case 'alt_address2':
                        $row[] = optional($membership->altContactInfos->first())->address2 ?? '';
                        break;
                    case 'alt_city':
                        $row[] = optional($membership->altContactInfos->first())->city ?? '';
                        break;
                    case 'alt_state':
                        $row[] = optional($membership->altContactInfos->first())->state ?? '';
                        break;
                    case 'alt_postal_code':
                        $row[] = optional($membership->altContactInfos->first())->postal_code ?? '';
                        break;
                    case 'alt_country':
                        $row[] = optional($membership->altContactInfos->first())->country ?? '';
                        break;
                    case 'alt_email':
                        $row[] = optional($membership->altContactInfos->first())->address ?? '';
                        break;
                    case 'alt_phone':
                        $row[] = optional($membership->altContactInfos->first())->phone ?? '';
                        break;
                    case 'email':
                        $row[] = $membership->email ?? '';
                        break;
                    case 'dob':
                        $row[] = $membership->dobMonth.'-'.$membership->dob.'-'.$membership->dobYear ?? '';
                        break;
                    case 'plan_name':
                       $row[] = optional($membership->memberships->first()->plan ?? null)->name ?? '';
                        break;
                    case 'user_status':
                        if(!empty(optional($membership->memberships->first()->plan ?? null)->name)){
                            $row[] = 'Member';
                        }else{
                            $row[] = 'User';
                        }
                       
                        break;    
                    case 'allow_member':
                        $row[] = $membership->plan->allow_member ?? '';
                        break;
                    case 'life':
                        $row[] = $membership->plan->duration_days ?? '';
                        break;
                    case 'join_date':
                        $row[] = $membership->start_date ? \Carbon\Carbon::parse($membership->start_date)->format('m-d-Y') : '';
                        break;
                    case 'payment_type':
                        $row[] = $membership->payment_type ?? '';
                        break;
                    case 'expire_date':
                        $row[] = $membership->grace_end_date ? \Carbon\Carbon::parse($membership->grace_end_date)->format('m-d-Y') : '';
                        break;
                    case 'renewal_date':
                         $row[] = $this->safeFormatDate($membership->renewal_date, 'Y-m-d');
                        break;
                    case 'acc_primary':
                        $row[] = $membership->parent_user_id ? 'Yes' : 'No';
                        break;
                    case 'membership_tie_id':
                        $row[] = $membership->membership_tie_id ?? '';
                        break;
                    case 'membership_number':
                        $row[] = $membership->membership_number ?? '';
                        break;
                    case 'duration_days':
                        if ($membership->end_date) {
                            $today = \Carbon\Carbon::today();
                            $end = \Carbon\Carbon::parse($membership->end_date);

                            $row[] = $today->gt($end) ? '0' : $today->diffInDays($end);
                        } else {
                            $row[] = ' ';
                        }
                        break;
                    case 'address':
                        $row[] = $membership->address ?? '';
                        break;
                    case 'address2':
                        $row[] = $membership->address2 ?? '';
                        break;
                    case 'city':
                        $row[] = $membership->city ?? '';
                        break;
                    case 'state':
                        $row[] = $membership->state ?? '';
                        break;
                    case 'postal_code':
                        $row[] = $membership->postal_code ?? '';
                        break;
                    case 'country':
                        $row[] = $membership->country ?? '';
                        break;
                    case 'mobile_number':
                        $row[] = $membership->mobile_number ?? '';
                        break;
                     case 'cell_phone':
                        $row[] = $membership->cell_phone ?? '';
                        break;    
                    case 'int_phone':
                        $row[] = $membership->int_phone ?? '';
                        break;
                    case 'website':
                        $row[] = $membership->website ?? '';
                        break;
                    case 'company':
                        $row[] = $membership->company ?? '';
                        break;
                        
                    case 'referred_by':
                        $row[] = $membership && $membership->parentUser
                            ? $membership->parentUser->first_name . ' ' . $membership->parentUser->last_name
                            : 'Self';
                        break;
                    default:
                        $row[] = $membership->$field ?? '';
                        break;
                }
            }

            fputcsv($file, $row);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}

    public function exportCSVUsersSelected2_olfd(Request $request)
    {
        
        $fields = $request->input('fields', []);
        // dd($fields);
        if (empty($fields)) {
            return redirect()->back()->with('error', 'Please select at least one field to export.');
        }

        $memberships = User::with('altContactInfos')->get();

         if ($request->filled('from_date')) {
                $from = Carbon::createFromFormat('m-d-Y', $request->from_date)->format('Y-m-d');
                $query->whereDate('created_at', '>=', $from);
            }

            if ($request->filled('to_date')) {
                $to = Carbon::createFromFormat('m-d-Y', $request->to_date)->format('Y-m-d');
                $query->whereDate('created_at', '<=', $to);
            }
    
        $filename = "ExportUsers.csv";
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($memberships, $fields) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $fields);

            foreach ($memberships as $membership) {
                $row = [];

                foreach ($fields as $field) {
                    
                    switch ($field) {
                        
                        case 'user_name':
                            $row[] = $membership ? "{$membership->prefix} {$membership->first_name} {$membership->last_name}" : '';
                            break;
                        case 'first_name':
                            $row[] = $membership ? "{$membership->first_name}" : '';
                            break;
                        case 'preferred_name':
                            $row[] = $membership ? "{$membership->preferred_name}" : '';
                            break;
                        case 'prefix':
                            $row[] = $membership ? "{$membership->prefix}" : '';
                            break;
                        
                        case 'middle':
                            $row[] = $membership ? "{$membership->middle}" : '';
                            break;
                        case 'maiden_name':
                            $row[] = $membership ? "{$membership->maiden_name}" : '';
                            break;
                        case 'use_maiden':
                            $row[] = $membership ? "{$membership->use_maiden}" : '';
                            break;
                        
                        case 'last_name':
                            $row[] = $membership ? "{$membership->last_name}" : '';
                            break;
                        case 'suffix':
                            $row[] = $membership ? "{$membership->suffix}" : '';
                            break;

                        // case 'active':
                        //     $row[] = $membership ? "{$membership->suffix}" : '';
                        //     break;    
                        case 'alt_address':
                            // $row[] = $membership ? "{$membership->altContactInfos->address}" : '';
                            $row[] = optional($membership->altContactInfos->first())->address ?? '';
                            break;
                        case 'alt_address2':
                            // $row[] = $membership ? "{$membership->altContactInfos->address2}" : '';
                            $row[] = optional($membership->altContactInfos->first())->address2 ?? '';
                            break;
                        case 'alt_city':
                            // $row[] = $membership->altContactInfos ? "{$membership->altContactInfos->city}" : '';
                            $row[] = optional($membership->altContactInfos->first())->city ?? '';
                            break;  
                        case 'alt_state':
                            // $row[] = $membership->altContactInfos ? "{$membership->altContactInfos->state}" : '';
                            $row[] = optional($membership->altContactInfos->first())->state ?? '';
                            break;
                        case 'alt_postal_code':
                            // $row[] = $membership->altContactInfos ? "{$membership->altContactInfos->postal_code}" : '';
                            $row[] = optional($membership->altContactInfos->first())->postal_code ?? '';
                            break;
                        case 'alt_country':
                            // $row[] = $membership->altContactInfos ? "{$membership->altContactInfos->country}" : '';
                            $row[] = optional($membership->altContactInfos->first())->country ?? '';
                            break;
                        case 'alt_email':
                            // $row[] = $membership->altContactInfos ? "{$membership->altContactInfos->email}" : '';
                            $row[] = optional($membership->altContactInfos->first())->address ?? '';
                            break;
                        case 'alt_phone':
                            // $row[] = $membership->altContactInfos ? "{$membership->altContactInfos->phone}" : '';
                            $row[] = optional($membership->altContactInfos->first())->phone ?? '';
                            break;                                      
                        case 'email':
                            $row[] = $membership->email ?? '';
                            break;
                        case 'dob':
                            $row[] = $membership->dobMonth.'-'.$membership->dob.'-'.$membership->dobYear ?? '';
                            break;
                        case 'plan_name':
                            $row[] = $membership->plan->name ?? '';
                            break;
                        case 'allow_member':
                            $row[] = $membership->plan->allow_member ?? '';
                            break;
                        case 'life':
                            $row[] = $membership->plan->duration_days ?? '';
                            break;
                        case 'date_paid':
                            // $latestPayment = $membership->paymentHistories->sortByDesc('paid_at')->first();
                            // $row[] = $latestPayment ? \Carbon\Carbon::parse($latestPayment->paid_at)->format('m-d-Y') : '';
                            // $row[] = optional($membership->paymentHistories->sortByDesc('paid_at')->first())->paid_at ?? '';
                            break;
                        case 'join_date':
                            $row[] = $membership->state ?? '';
                            break;    
                        case 'payment_type':
                            $row[] = $membership->payment_type ?? '';
                            break; 
                        case 'expire_date':
                            $row[] = $membership->grace_end_date ? \Carbon\Carbon::parse($membership->grace_end_date)->format('m-d-Y') : '';                                             
                            break;
                        case 'renewal_date':
                            $row[] = $membership->renewal_date ? \Carbon\Carbon::parse($membership->renewal_date)->format('m-d-Y') : '';                                             
                            break;    
                        case 'acc_primary':
                            $row[] = $membership->parent_user_id  ? 'Yes' : 'No';                                            
                            break;
                        case 'membership_tie_id':
                            $row[] = $membership->membership_tie_id  ?? '';                                            
                            break;
                        case 'membership_number':
                            $row[] = $membership->membership_number  ?? '';                                            
                            break;
                        case 'duration_days':
                            if ($membership->end_date) {
                                $today = \Carbon\Carbon::today();
                                $end = \Carbon\Carbon::parse($membership->end_date);

                                if ($today->gt($end)) {
                                    $row[] = '0';
                                } else {
                                    $remainingDays = $today->diffInDays($end);
                                    $row[] = "$remainingDays";
                                }
                            } else {
                                $row[] = ' ';
                            }
                            break;                         
                        case 'address':
                            $row[] = $membership->address ?? '';
                            break;
                        case 'address2':
                            $row[] = $membership->address2 ?? '';
                            break;
                        case 'city':
                            $row[] = $membership->city ?? '';
                            break;
                        case 'state':
                            $row[] = $membership->state ?? '';
                            break;
                        case 'postal_code':
                            $row[] = $membership->postal_code ?? '';
                            break;
                        case 'country':
                            $row[] = $membership->country ?? '';
                            break;
                        case 'cell_phone':
                            $row[] = $membership->cell_phone ?? '';
                            break;
                        case 'int_phone':
                            $row[] = $membership->int_phone ?? '';
                            break;
                        case 'email':
                            $row[] = $membership->email ?? '';
                            break;
                        case 'website':
                            $row[] = $membership->website ?? '';
                            break;
                        case 'company':
                            $row[] = $membership->company ?? '';
                            break;        
                        case 'referred_by':
                            $row[] = $membership && $membership->parentUser
                                ? $membership->parentUser->first_name . ' ' . $membership->parentUser->last_name
                                : 'Self';
                            break;
                        default:
                            $row[] = $membership->$field ?? '';
                            break;
                    }
                }

                fputcsv($file, $row);
            }

            fclose($file);
        };

        

        return response()->stream($callback, 200, $headers);
    }
    // end
	public function exportCSVMambershipOld()
	{
		$users = UserMembership::all();

		$filename = "mamber_user.csv";
		$headers = [
			"Content-type" => "text/csv",
			"Content-Disposition" => "attachment; filename=$filename",
			"Pragma" => "no-cache",
			"Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
			"Expires" => "0"
		];

		$columns = [
			'user_id', 'membership_plan_id', 'start_date', 'end_date', 'status','payment_type', 'created_at', 'updated_at'
		];

		$callback = function () use ($users, $columns) {
			$file = fopen('php://output', 'w');
			fputcsv($file, $columns); // CSV headings

			foreach ($users as $user) {
				$row = [];
				foreach ($columns as $column) {
					$row[] = $user->$column ?? ''; // Null ko empty string
				}
				fputcsv($file, $row);
			}

			fclose($file);
		};

		return response()->stream($callback, 200, $headers);
	}
	
	
	public function memberShipDataimportCsv(Request $request)
	{
		$request->validate([
			'csv_file' => 'required|mimes:csv,txt,xlsx|max:2048',
		]);

		$file = $request->file('csv_file');
		$csvData = file_get_contents($file->getRealPath());
		//dd($csvData);
		$rows = array_map('str_getcsv', explode("\n", $csvData));
		$header = array_map('trim', $rows[0]);
		//dd($header);
		unset($rows[0]); // Remove header row

		$imported = 0;
		foreach ($rows as $row) {
            if (empty(array_filter($row))) {
            break;
        }
			if (count($row) < count($header)) continue;

			$data = array_combine($header, $row);

			// Skip if email or username is empty
			//if (empty($data['email']) || empty($data['username'])) continue;

			// Optional duplicate check
			//$exists = User::where('email', $data['email'])->orWhere('username', $data['username'])->first();
			//if ($exists) continue;

			UserMembership::create([
				'user_id' => $data['user_id'] ?? null,
				'membership_number' => $data['membership_number'] ?? null,
				'membership_plan_id' => $data['membership_plan_id'] ?? null,
				'start_date' => $data['start_date'] ?? null,
				'used_slots' => $data['used_slots'] ?? null,
				// 'end_date' => $data['end_date'] ?? null,
				// 'status' => $data['status'] ?? null,
                'start_date' => $this->safeParseDate($data['start_date'] ?? null),
				'end_date'   => $this->safeParseDate($data['end_date'] ?? null),
				'grace_end_date'   => $this->safeParseDate($data['grace_end_date'] ?? null),
				
				'created_at' => $this->safeParseDate($data['created_at'] ?? now()),
				'updated_at' => $this->safeParseDate($data['updated_at'] ?? now()),
				
			]);

			$imported++;
		}

		return back()->with('success', "$imported UserMembership imported successfully.");
	}
	
	
	public function updateGraceEndDateFromCsv(Request $request)
{
    $request->validate([
        'csv_file' => 'required|mimes:csv,txt,xlsx|max:2048',
    ]);

    $file = $request->file('csv_file');
    $csvData = file_get_contents($file->getRealPath());
    $rows = array_map('str_getcsv', explode("\n", $csvData));
    $header = array_map('trim', $rows[0]);
    unset($rows[0]); // remove header

    $updated = 0;
    foreach ($rows as $row) {
        if (empty(array_filter($row))) {
            continue;
        }

        if (count($row) < count($header)) continue;

        $data = array_combine($header, $row);
        
        // Find the membership record
        $membership = UserMembership::where('user_id', $data['user_id'])->first();

        if ($membership) {
            $membership->grace_end_date = $this->safeParseDate($data['grace_end_date'] ?? null);
            $membership->save();
            $updated++;
        }
    }

    return back()->with('success', "$updated UserMembership records updated with grace_end_date.");
}
	
	public function viewUserDetails($id)
	{
        
		$data = UserMembership::with(['plan', 'user','user.parentUser','paymentHistories'])->find($id);
    
		if (!$data) {
			return response()->json(['status' => false, 'message' => 'User not found'], 404);
		}

		return response()->json(['status' => true, 'data' => $data]);
	}

    public function editUserDetails($id){
        $membership = UserMembership::with(['plan', 'user'])->find($id);
        if (!$membership) {
			return response()->json(['status' => false, 'message' => 'User not found'], 404);
		}
        $plans = Subscription::select('id', 'name')->get();
        return response()->json([
        'status' => true,
        'membership' => $membership,
        'plans' => $plans
         ]);
    }

    public function updateUserMembership(Request $request)
{
    $userAuth = auth()->user();

    $request->validate([
        'id' => 'required|exists:user_memberships,id',
        'membership_plan_id' => 'required|exists:subscriptions,id',
        'joining_date' => 'required',
        'start_date' => 'required',
        'end_date' => 'nullable',
        'grace_end_date' => 'nullable',
    ]);

    $membership = UserMembership::findOrFail($request->id);
    $plan = Subscription::findOrFail($request->membership_plan_id);

    $data = [
        'membership_plan_id' => $request->membership_plan_id,
        'membership_number'  => $request->membership_number,
        'joining_date'       => Carbon::createFromFormat('m-d-Y', $request->joining_date)->format('Y-m-d'),
        'start_date'         => Carbon::createFromFormat('m-d-Y', $request->start_date)->format('Y-m-d'),

        // 🔥 ALWAYS reset notifications (THIS is important)
        'notified_7days_at'  => null,
        'notified_30days_at' => null,
        'notified_grace_at'  => null,

        'last_update_membership' => $userAuth->name,
    ];

    if ($plan->is_lifetime == 1) {
        // ✅ Lifetime plan
        $data['end_date'] = null;
        $data['grace_end_date'] = null;
    } else {
        // ✅ Normal plan
        $data['end_date'] = $request->filled('end_date')
            ? Carbon::createFromFormat('m-d-Y', $request->end_date)->format('Y-m-d')
            : null;

        $data['grace_end_date'] = $request->filled('grace_end_date')
            ? Carbon::createFromFormat('m-d-Y', $request->grace_end_date)->format('Y-m-d')
            : null;
    }

    $membership->update($data);

    return response()->json([
        'status' => true,
        'message' => 'Membership updated successfully'
    ]);
}


   public function updateUserMembership_old(Request $request)
{
    $userAuth = auth()->user();

    $request->validate([
        'id' => 'required|exists:user_memberships,id',
        'membership_plan_id' => 'required|exists:subscriptions,id',
        'joining_date' => 'required',
        'start_date' => 'required',
        'end_date' => 'nullable',
        'grace_end_date' => 'nullable',
    ]);

    $membership = UserMembership::findOrFail($request->id);
    $plan = Subscription::findOrFail($request->membership_plan_id);

    $membership->membership_plan_id = $request->membership_plan_id;
    $membership->membership_number = $request->membership_number;

    $membership->joining_date = Carbon::createFromFormat('m-d-Y', $request->joining_date)->format('Y-m-d');
    $membership->start_date   = Carbon::createFromFormat('m-d-Y', $request->start_date)->format('Y-m-d');

    if ($plan->is_lifetime == 1) {
        // ✅ Lifetime plan
        $membership->end_date = null;
        $membership->grace_end_date = null;
    } else {
        // ✅ Normal plan
        if ($request->filled('end_date')) {
            $membership->end_date = Carbon::createFromFormat('m-d-Y', $request->end_date)->format('Y-m-d');
        }

        if ($request->filled('grace_end_date')) {
            $membership->grace_end_date = Carbon::createFromFormat('m-d-Y', $request->grace_end_date)->format('Y-m-d');
        }
        $membership->notified_7days_at = null;
        $membership->notified_30days_at = null;
        $membership->notified_grace_at = null;
    }

    $membership->last_update_membership = $userAuth->name;
    
    $membership->save();

    return response()->json([
        'status' => true,
        'message' => 'Membership updated successfully'
    ]);
}

	
	public function getAllUser()
    {
        
        // $data = User::all();
        $data = UserMembership::with(['plan','user']) // yaha relationship ka use ho raha hai
        ->get();
       //   dd($data);                 
        return $data;
    }
	
	
	public function registerOtherMember(Request $request)
{
    
    try {
        $validator = Validator::make($request->all(), [
            'prefix' => 'nullable|string|max:191',
            'preferred_name' => 'nullable|string|max:191',
            'middle' => 'nullable|string|max:191',
            'maiden_name' => 'nullable|string|max:191',
            'use_maiden' => 'nullable|string|max:191',
            'suffix' => 'nullable|string|max:191',
            'address' => 'nullable|string|max:191',
            'address2' => 'nullable|string|max:191',
            'postal_code' => 'nullable|string|max:191',
            'cell_phone' => 'nullable|string|max:191',
            'int_phone' => 'nullable|string|max:191',
            'avatar' => 'nullable|string|max:191',
            'website' => 'nullable|string|max:191',
            'preferred' => 'nullable|string|max:191',
            'company' => 'nullable|string|max:191',
            'first_name' => 'nullable|string|max:191',
            'last_name' => 'nullable|string|max:191',
            'state' => 'nullable|string|max:191',
            'city' => 'nullable|string|max:191',
            'email' => 'nullable|email',
            'username' => 'nullable|string|unique:users,username',
            'password' => 'nullable|string|min:6|confirmed',
            'mobile_number' => 'nullable|string',
            'dob' => 'nullable|string',
            'dobMonth' => 'nullable|string',
            'dobYear' => 'nullable|string',
			'membership_plan_id' => 'required|exists:user_memberships,membership_plan_id,user_id,' . $request->parent_user_id,
            'parent_user_id' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }
		DB::beginTransaction();
        // Step 1: Get Parent User
        $parentUser = User::find($request->parent_user_id);

        // Step 2: Check membership plan
       // $membership = $parentUser->activeMembership();
         $plan = Subscription::findOrFail($request->membership_plan_id);
		 $membership = UserMembership::where('user_id', $parentUser->id)
            ->where('membership_plan_id', $request->membership_plan_id)
            ->where('status', 'active')
            ->latest('start_date')
            ->first();

        if (!$membership || !$membership->plan) {
            return response()->json(['message' => 'Parent user has no active membership plan.'], 403);
        }

        $allowed = (int) $membership->plan->allow_member ?? 0;
        //$current = $parentUser->familyMembers()->count();
		 $current = User::where('parent_user_id', $parentUser->id)
            ->whereHas('memberships', function ($q) use ($request) {
                $q->where('membership_plan_id', $request->membership_plan_id);
            })->count();

        if ($allowed === 0) {
            return response()->json(['message' => 'Plan does not allow additional accounts.'], 403);
        }

        if ($membership->used_slots >= $allowed) {
            return response()->json([
                'message' => "You have already created {$allowed} members for this plan."
            ], 403);
        }

        // Step 3: Create Family Member User
		//DB::beginTransaction();
        $user = new User();
        $user->prefix = $request->prefix;
        $user->preferred_name = $request->preferred_name;
        $user->middle = $request->middle;
        $user->maiden_name = $request->maiden_name;
        $user->use_maiden = $request->use_maiden;
        $user->suffix = $request->suffix;
        $user->dob = $request->dob;
        $user->dobMonth = $request->dobMonth;
        $user->dobYear = $request->dobYear;
        $user->address = $request->address;
        $user->address2 = $request->address2;
        $user->postal_code = $request->postal_code;
        $user->cell_phone = $request->cell_phone;
        $user->int_phone = $request->int_phone;
        $user->preferred = $request->preferred;
        $user->website = $request->website;
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->company = $request->company;
        $user->username  = $request->username;
        $user->mobile_number = $request->mobile_number;
        $user->state = $request->state;
        $user->city = $request->city;
        $user->email = $request->email;
        $user->user_type = 'user';
        $user->parent_user_id = $request->parent_user_id;
        $user->password = Hash::make($request->password);
        $user->save();
		
		// Step 4: Attach Membership to the Family Member
		$startDate = now();
		$endDate = $startDate->copy()->addDays($membership->plan->duration_days);
		$existingMemberships = UserMembership::where('user_id', $request->user_id)
			 ->where('membership_plan_id', $request->membership_plan_id)
			->count();
		//dd($existingMemberships);
        
		
		 DB::table('user_memberships')
        ->where('membership_number', '>=', 4000)
        ->lockForUpdate()
        ->get();
        // Find the first available membership number starting from 4000
			$startNumber = 4000;
			$existingNumbers = UserMembership::whereRaw('CAST(membership_number AS UNSIGNED) >= ?', [4000])
			->orderByRaw('CAST(membership_number AS UNSIGNED)')
			->pluck('membership_number')
			->map(fn($n) => (int) $n)
			->toArray();

			$nextMembershipNumber = $startNumber;
			foreach ($existingNumbers as $num) {
				if ($num == $nextMembershipNumber) {
					$nextMembershipNumber++;
				} else {
					break; // Found a gap, stop here
				}
			}
		$userMembership = UserMembership::create([
            'user_id' => $user->id,
            'membership_plan_id' => $membership->membership_plan_id,
            'start_date' => $membership->start_date,
            'end_date' => $membership->end_date,
            'grace_end_date' => $membership->grace_end_date,
            'membership_number' => $nextMembershipNumber,
            'status' => 'active',
			'type' => 'Reference',
        ]);
		$membership->increment('used_slots');
		 DB::commit();

        
        // Optional: Email Welcome
       if (!empty($user->email)) {
        //    Mail::to($user->email)->send(new WelcomeUserMail($user));
           Mail::to($user->email)->send(new SecondaryMembershipMail($userMembership, $plan));
       }

        return response()->json([
            'message' => 'Member registered successfully.',
            'user' => $user,
			 'membership' => $userMembership,
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'An error occurred during registration',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function renew(Request $request)
{
    
    $request->validate([
        'user_membership_id' => 'required|exists:user_memberships,id',
        'transaction_id' => 'required|unique:payment_histories,transaction_id',
        'amount' => 'nullable|numeric',
        'currency' => 'nullable|string',
        'payment_gateway' => 'nullable|string',
        'status' => 'nullable|string',
    ]);
    DB::beginTransaction();
     try {
    $today = now();
    $membership = UserMembership::where('id', $request->user_membership_id)
                        ->where('user_id', $request->user_id)
                        ->firstOrFail();
      // Check if grace period is already over                   
    if ($membership->grace_end_date && $today->gt($membership->grace_end_date)) {
            return response()->json([
                'message' => 'Membership is fully expired and cannot be renewed. Grace period is also over.',
            ], 403);
        }

    $plan = Subscription::findOrFail($membership->membership_plan_id);                    
       
    // Calculate new start date based on current membership
            if ($membership->grace_end_date && $today->lte($membership->grace_end_date)) {
                $endDateObject = Carbon::parse($membership->end_date);
                // $startDate = $membership->end_date->copy()->addDay();
                $startDate = $endDateObject->copy()->addDay();
            } else {
                $startDate = $today;
            }
    $endDate = $startDate->copy()->addDays($plan->duration_days);
    $graceEndDate = $endDate->copy()->addDays(30);                    
    // Save old record to history
    MembershipHistory::create([
        'user_membership_id' => $membership->id,
        'user_id' => $membership->user_id,
        'membership_plan_id' => $membership->membership_plan_id,
        'start_date' => $membership->start_date,
        'end_date' => $membership->end_date,
        'grace_end_date' => $membership->grace_end_date,
        'status' => $membership->status,
    ]);
    
    // Update current membership
    $membership->start_date = $startDate;
    $membership->end_date = $endDate;
    $membership->grace_end_date = $graceEndDate;
    $membership->renewal_date =  now();
    $membership->status = 'active'; // optional
    $membership->notified_30days_at = null;
    $membership->notified_7days_at = null;
    $membership->save();

    $childUsers = User::where('parent_user_id', $membership->user_id)->get();

            foreach ($childUsers as $child) {
            $childMembership = UserMembership::where('user_id', $child->id)
                ->where('membership_plan_id', $membership->membership_plan_id)
                ->where('status', 'active')
                ->latest('start_date')
                ->first();

            if ($childMembership) {
                // Save old child membership to history
                MembershipHistory::create([
                    'user_membership_id' => $childMembership->id,
                    'user_id' => $childMembership->user_id,
                    'membership_plan_id' => $childMembership->membership_plan_id,
                    'start_date' => $childMembership->start_date,
                    'end_date' => $childMembership->end_date,
                    'grace_end_date' => $childMembership->grace_end_date,
                    'status' => $childMembership->status,
                ]);

                // Update child membership dates to match parent
                $childMembership->start_date = $startDate;
                $childMembership->end_date = $endDate;
                $childMembership->grace_end_date = $graceEndDate;
                $childMembership->status = 'active';
                $childMembership->save();

                // Optionally send email to child user
                if (!empty($child->email)) {
                    Mail::to($child->email)->send(new \App\Mail\SecondaryMembershipRenewedMail($childMembership, $plan));
                }
            }
        }

    // 4. Save payment history
     $paymentInfo =   PaymentHistory::create([
            'user_id' => $membership->user_id,
            'membership_plan_id' => $membership->membership_plan_id, 
            'payment_gateway' => $request->payment_gateway,
            'paypal_order_id' => $request->paypal_order_id,
            'transaction_id' => $request->transaction_id,
            'amount' => $request->amount,
            'currency' => $request->currency,
            'status' => $request->status,
            'paid_at' => now(),
        ]);

        $user = User::find($membership->user_id);
        $plan = Subscription::find($membership->membership_plan_id);
        \Mail::to($user->email)->send(new \App\Mail\MembershipRenewedMail($membership, $plan,$paymentInfo));

        DB::commit();

        return response()->json([
            'message' => 'Membership renewed successfully',
            'membership' => $membership,
        ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Membership renewal failed',
                'error' => $e->getMessage()
            ], 500);
        }
}

protected function convertDate($date)
{
    if (!$date) return null;

    try {
        return Carbon::createFromFormat('m-d-Y', trim($date))->format('Y-m-d');
    } catch (\Exception $e) {
        return null; // handle invalid date format
    }
}
	
	private function safeParseDate($date)
{
    $date = trim($date);

    if (empty($date)) {
        return null;
    }

    try {
        return \Carbon\Carbon::createFromFormat('m-d-Y', $date)->format('Y-m-d');
    } catch (\Exception $e) {
        // You can log this if needed
        return null;
    }
}

public function addMembershipUser(Request $request)
{
    // dd($request->all());
    $request->validate([
        'payment_gateway' => 'required|in:cash,card,check,comp',
        // cash case
        'cash_amount' => 'required_if:payment_gateway,cash|nullable|numeric',

        // card case
        'card_number' => 'required_if:payment_gateway,card|nullable|string|max:16',
        'card_amount' => 'required_if:payment_gateway,card|nullable|numeric',

        // check case
        'check_number' => 'required_if:payment_gateway,check|nullable|string|max:6',
        'check_date'   => 'required_if:payment_gateway,check|nullable|string',
        'check_amount' => 'required_if:payment_gateway,check|nullable|numeric',

        'user_type'         => 'required|in:new,existing',
        'user_id '       => 'nullable|numeric|min:0',
        'existing_user_id'  => 'nullable|exists:users,id',
       'username' => [
            'required_if:user_type,new',
            'string',
            Rule::unique('users', 'username')->ignore($request->existing_user_id),
        ],
        'email' => [
        'required',
        'email',

    ],
        'mobile_number' => [
        'required',
        'regex:/^(\(\d{3}\)\s?\d{3}-\d{4}|\d{3}-\d{3}-\d{4}|\d{10})$/'
    ],
        'postal_code' => ['nullable', 'regex:/^\d{5}(-\d{4})?$/'],
        'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^[A-Z](?=.*[!@#$%^&*()_+{}\[\]:;\'<>,.?\/~`|\\-]).{7,}$/'
            ],
        // 'membership_plan_id' => 'required|exists:membership_plans,id',
        // 'start_date' => 'required|date',
        // 'end_date' => 'required|date|after_or_equal:start_date',
    ], [
       'username.required_if' => 'The username field is required for new users.',
        'username.unique'      => 'This username already exists. Please choose another.',
        'email.regex' => 'Enter a valid email (e.g., user@gmail.com, user@yahoo.com, user@domain.in).',
        'password.regex' => 'Password must start with a capital letter, include a special character, and be at least 8 characters long.',
        'postal_code.regex' => 'Enter a valid Postal code (e.g., 12345 or 12345-6789).',
        'mobile_number.regex' => 'Enter a valid phone number (e.g., 1234567890 or (123) 456-7890).',
    ]);
    DB::beginTransaction();
    try {
         $userId = null;
          $user = null;
        // Step 1: Check user exist or not
        // $userExists = User::where('username', $request->username)->exists();
        // //  dd($userExists);
        // if ($userExists) {
        //     return response()->json(['success' => false, 'message' => 'This user already exists!'], 422);
        // }

        if ($request->user_type === 'existing') {
            $user = User::findOrFail($request->existing_user_id);
            // $user->first_name = $request->first_name;
            // $user->last_name = $request->last_name;
            $user->postal_code = $request->postal_code;
            $user->country = $request->country;
            $user->state = $request->state;
            $user->city = $request->city;
            $user->address = $request->address;
            $user->save();
            $userId = $request->existing_user_id;
           
        }else {
        
        
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'username' => $request->username,
                'mobile_number' => $request->mobile_number,
                'country' => $request->new_user_country ?? $request->country,
                'state' =>$request->new_user_state ?? $request->state,
                'address' => $request->address,
                'city' => $request->new_user_city ?? $request->city,
                'admin_notes' => $request->admin_notes,
                'postal_code' => $request->new_user_postal_code ?? $request->postal_code,
                'password' => Hash::make($request->password), // default password (can be reset later)
                'status' => 1,
            ]);

            $userId = $user->id;
           
            //  dd($userId);
        }
        
    //    DB::table('user_memberships')
    //         ->where('membership_number', '>=', 4000)
    //         ->lockForUpdate()
    //         ->get();
        // $startNumber = 4000;
        // $existingNumbers = UserMembership::whereRaw('CAST(membership_number AS UNSIGNED) >= ?', [$startNumber])
        //     ->orderByRaw('CAST(membership_number AS UNSIGNED)')
        //     ->pluck('membership_number')
        //     ->map(fn($n) => (int) $n)
        //     ->toArray();
            
        //     $nextMembershipNumber = $startNumber;
        //     foreach ($existingNumbers as $num) {
        //         if ($num == $nextMembershipNumber) {
        //             $nextMembershipNumber++;
        //         } else {
        //             break; // Found a gap
        //         }
        //     }

        $maxMembershipNumber = UserMembership::where('membership_number', '>=', 4000)
            ->lockForUpdate()
            ->max('membership_number');

        $nextMembershipNumber = ($maxMembershipNumber ?? 3999) + 1;
        
        
        $startDate = Carbon::parse($request->start_date)->format('Y-m-d');
        $plan = Subscription::findOrFail($request->membership_plan_id);
        if ($plan->is_lifetime) {
            $endDate = null;
            $graceEndDate = null;
        } else {
            $endDate   = Carbon::parse($request->end_date)->format('Y-m-d');
            $graceEndDate = Carbon::parse($endDate)->addDays(30)->format('Y-m-d');
            }
        if($request->payment_gateway == "comp"){
            $paid_at   = now();
        }else{

            $paid_at   = Carbon::parse($request->paid_at)->format('Y-m-d');
        }    
        // Step 2: Create Membership/
        
        $membership = UserMembership::create([
            'user_id' => $userId,
            'membership_plan_id' => $request->membership_plan_id,
            'start_date' => $startDate,
            'joining_date' => $startDate,
            'end_date' => $endDate,
            'grace_end_date' => $graceEndDate,
            'status' => $request->status ?? 'active',
            'used_slots' => 1,
            'payment_type' =>  $request->payment_gateway,
            'membership_number'  => $nextMembershipNumber,
        ]);
        // dd($membership);
        // Step 3: Payment History
        $check_date = null;
        // dd($request->check_date);
        if (!empty($request->check_date)) {
            $check_date = Carbon::createFromFormat('m-d-Y', $request->check_date)->format('Y-m-d');
        }
        
       $paymentInfo =  PaymentHistory::create([
            'user_id' => $userId,
            'membership_plan_id' => $request->membership_plan_id,
            'payment_gateway' => $request->payment_gateway,
            'notes' => $request->admin_notes,
            'transaction_id' => $request->transaction_id ?? ' ',
            'check_number' => $request->check_number ?? ' ',
            'card_number' => $request->card_number ?? ' ',
            'cash_amount' => $request->cash_amount ?? ' ',
            'card_amount' => $request->card_amount ?? ' ',
            'toward_donation' => $request->toward_donation ?? ' ',
            'toward_event' => $request->toward_event ?? ' ',
            'toward_store' => $request->toward_store ?? ' ',
            'miscellaneous' => $request->miscellaneous ?? ' ',
            'check_date' => $check_date ?: null,
            'check_amount' => $request->check_amount ?? '00.00',
            'amount' => $request->amount ?? '00.00',
            'currency' => $request->currency ?? 'USD',
            'status' => 'completed',
            'paid_at' => $paid_at,
        ]);

        $plan = Subscription::find($request->membership_plan_id);
        $plainPassword = $request->password;
        
        \Mail::to($user->email ?? $request->email)->send(new MembershipCreatedMail($membership, $plan, $paymentInfo, $plainPassword ));

        DB::commit();
        return response()->json(['success' => true, 'message' => 'Membership User added successfully']);
    } catch (\Exception $e) {
        DB::rollBack();
        dd($e->getMessage());
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}


public function renewView($id)
{
    // dd($id);
    $membership = UserMembership::with(['user', 'plan'])->findOrFail($id);

    return response()->json([
        'status' => true,
        'data' => $membership
    ]);
}

public function adminRenew(Request $request)
{
    // dd($request->all());
    $userAuth = auth()->user();

    $request->validate([
        'user_membership_id' => 'required|exists:user_memberships,id',
        'payment_gateway'    => 'required|in:cash,card,check,comp',

        // cash
        'cash_amount'  => 'required_if:payment_gateway,cash|nullable|numeric',

        // card
        'card_number'  => 'required_if:payment_gateway,card|nullable|string|max:16',
        'card_amount'  => 'required_if:payment_gateway,card|nullable|numeric',

        // check
        'check_number' => 'required_if:payment_gateway,check|nullable|string|max:10',
        'check_date'   => 'required_if:payment_gateway,check|nullable|string',
        'check_amount' => 'required_if:payment_gateway,check|nullable|numeric',
    ]);

    DB::beginTransaction();

    try {
        $today = now();

        /** -------------------------------------------------
         *  1️⃣ REQUESTED + ROOT USER
         * -------------------------------------------------*/
        $requestedMembership = UserMembership::findOrFail($request->user_membership_id);
        // dd($requestedMembership->user_id);
        $currentUser = User::findOrFail($requestedMembership->user_id);

        $rootUser = $currentUser->parent_user_id
            ? User::findOrFail($currentUser->parent_user_id)
            : $currentUser;

        /** -------------------------------------------------
         *  2️⃣ ROOT MEMBERSHIP
         * -------------------------------------------------*/
        $membership = UserMembership::where('user_id', $rootUser->id)
            ->where('membership_plan_id', $requestedMembership->membership_plan_id)
            ->latest('start_date')
            ->first();
        
        if (!$membership) {
            $membership = $requestedMembership;
        }

        /** -------------------------------------------------
         *  3️⃣ PLAN
         * -------------------------------------------------*/
        $isPlanChanged = $request->filled('membership_plan_id')
            && $request->membership_plan_id != $membership->membership_plan_id;

        $plan = Subscription::findOrFail(
            $request->membership_plan_id ?? $membership->membership_plan_id
        );

        /** -------------------------------------------------
         *  4️⃣ DATE CALCULATION
         * -------------------------------------------------*/
        if ($isPlanChanged) {
            $startDate = $today;
        } else {
            if ($membership->grace_end_date && $today->lte($membership->grace_end_date)) {
                $startDate = Carbon::parse($membership->end_date)->addDay();
               
            } else {
                $startDate = $today;
                
            }
        }

        if ($plan->is_lifetime == 1) {
            $endDate = null;
            $graceEndDate = null;
        } else {
            $endDate = $startDate->copy()->addDays($plan->duration_days);
            $graceEndDate = $endDate->copy()->addDays(30);
        }

        /** -------------------------------------------------
         *  5️⃣ HISTORY (ROOT)
         * -------------------------------------------------*/
        MembershipHistory::create([
            'user_membership_id' => $membership->id,
            'user_id' => $membership->user_id,
            'membership_plan_id' => $membership->membership_plan_id,
            'start_date' => $membership->start_date,
            'end_date' => $membership->end_date,
            'grace_end_date' => $membership->grace_end_date,
            'status' => $membership->status,
        ]);

        /** -------------------------------------------------
         *  6️⃣ UPDATE ROOT MEMBERSHIP
         * -------------------------------------------------*/
        // dd($startDate);
        $membership->update([
            'start_date' => $startDate,
            'end_date' => $endDate,
            'grace_end_date' => $graceEndDate,
            'membership_plan_id' => $plan->id,
            'payment_type' => $request->payment_gateway,
            'renewal_date' => now(),
            'status' => 'active',
            'notified_30days_at' => null,
            'notified_7days_at' => null,
            'notified_grace_at' => null,
            'last_update_renew_membership' => $userAuth->name,
        ]);

        /** -------------------------------------------------
         *  7️⃣ UPDATE CHILD MEMBERS
         * -------------------------------------------------*/
        $familyUsers = User::where('parent_user_id', $rootUser->id)->get();

        foreach ($familyUsers as $familyUser) {

            $childMembership = UserMembership::where('user_id', $familyUser->id)
                ->where('membership_plan_id', $membership->membership_plan_id)
                ->latest('start_date')
                ->first();

            if ($childMembership) {

                MembershipHistory::create([
                    'user_membership_id' => $childMembership->id,
                    'user_id' => $childMembership->user_id,
                    'membership_plan_id' => $childMembership->membership_plan_id,
                    'start_date' => $childMembership->start_date,
                    'end_date' => $childMembership->end_date,
                    'grace_end_date' => $childMembership->grace_end_date,
                    'status' => $childMembership->status,
                ]);

                $childMembership->update([
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'grace_end_date' => $graceEndDate,
                    'status' => 'active',
                ]);
            }
        }

        /** -------------------------------------------------
         *  8️⃣ PAYMENT HISTORY (ADMIN)
         * -------------------------------------------------*/
        $paid_at   = Carbon::createFromFormat('m-d-Y', $request->paid_at)->format('Y-m-d');
        $check_date = null;
        if (!empty($request->check_date)) {
            $check_date = Carbon::createFromFormat('m-d-Y', $request->check_date)->format('Y-m-d');
        }
        // dd($request->transaction_id);
        $paymentInfo = PaymentHistory::create([
            'user_id' => $requestedMembership->user_id,
            'membership_plan_id' => $plan->id,
           
            'payment_gateway' => $request->payment_gateway ?? 'manual',
            'notes' => $request->admin_notes,
            'transaction_id' => $request->transaction_id ?? ' ',
            'check_number' => $request->check_number ?? ' ',
            'check_number' => $request->check_number ?? ' ',
            'card_number' => $request->card_number ?? ' ',
            'cash_amount' => $request->cash_amount ?? ' ',
            'card_amount' => $request->card_amount ?? ' ',
            'toward_donation' => $request->toward_donation ?? ' ',
            'toward_event' => $request->toward_event ?? ' ',
            'toward_store' => $request->toward_store ?? ' ',
            'miscellaneous' => $request->miscellaneous ?? ' ',
            'check_date' => $check_date ?: null,
            'check_amount' => $request->check_amount ?? '00.00',
            'amount' => $request->renew_amount ?? '',
            'currency' => $request->currency ?? 'USD',
            'status' => $request->status ?? 'completed',
            'paid_at' => $paid_at,
        ]);

        /** -------------------------------------------------
         *  9️⃣ EMAIL
         * -------------------------------------------------*/
        Mail::to($rootUser->email)
            ->send(new \App\Mail\MembershipRenewedMail($membership, $plan, $paymentInfo));

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Membership renewed successfully by admin',
        ]);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
        ], 500);
    }
}

public function adminRenew_old(Request $request)
{

    
    $userAuth = auth()->user();

    $request->validate([

        'payment_gateway'    => 'required|in:cash,card,check,comp',

        // Cash case
        'cash_amount' => 'required_if:payment_gateway,cash|nullable|numeric',

        // Card case
        'card_number' => 'required_if:payment_gateway,card|nullable|string|max:16',
        'card_amount' => 'required_if:payment_gateway,card|nullable|numeric',

        // Check case
        'check_number' => 'required_if:payment_gateway,check|nullable|string|max:6',
        'check_date'   => 'required_if:payment_gateway,check|nullable|string',
        'check_amount' => 'required_if:payment_gateway,check|nullable|numeric',
        
        'user_membership_id' => 'required|exists:user_memberships,id',
        // 'transaction_id' => 'nullable|unique:payment_histories,transaction_id',
        // 'membership_plan_id' => 'required|exists:subscriptions,id',
        'amount' => 'nullable|numeric',
        'currency' => 'nullable|string',
        
        'status' => 'nullable|string',
    ]);

    DB::beginTransaction();
    try {
        $membership = UserMembership::where('id', $request->user_membership_id)
                        ->where('user_id', $request->user_id)
                        ->firstOrFail();        
       
        $plan = Subscription::findOrFail($membership->user_membership_plan_id ?? $membership->membership_plan_id);  
        
        MembershipHistory::create([
            'user_membership_id' => $membership->id,
            'user_id' => $membership->user_id,
            'membership_plan_id' => $membership->membership_plan_id,
            'start_date' => $membership->start_date,
            'end_date' => $membership->end_date,
            'grace_end_date' => $membership->grace_end_date,
            'status' => $membership->status,
        ]);

        $startDate = Carbon::createFromFormat('m-d-Y', $request->start_date)->format('Y-m-d');
        $endDate = Carbon::createFromFormat('m-d-Y', $request->end_date)->format('Y-m-d');
        $graceEndDate = Carbon::parse($endDate)->addDays(30)->format('Y-m-d');
        
        $paid_at   = Carbon::createFromFormat('m-d-Y', $request->paid_at)->format('Y-m-d');
        
        $membership->start_date = $startDate;
        $membership->end_date = $endDate;
        $membership->grace_end_date = $graceEndDate;
        $membership->membership_plan_id = $request->user_membership_plan_id ?? $request->membership_plan_id;
        $membership->payment_type = $request->payment_gateway ?? '';
        $membership->renewal_date = $paid_at ?? now();
        $membership->status = 'active'; // optional
        $membership->notified_30days_at = null;
        $membership->notified_7days_at = null;
        $membership->last_update_renew_membership = $userAuth->name;
        $membership->save();

        // Update child memberships if exist
        $childUsers = User::where('parent_user_id', $membership->user_id)->get();
        foreach ($childUsers as $child) {
            $childMembership = UserMembership::where('user_id', $child->id)
                ->where('status', 'active')
                ->latest('start_date')
                ->first();

            if ($childMembership) {
                MembershipHistory::create([
                    'user_membership_id' => $childMembership->id,
                    'user_id' => $childMembership->user_id,
                    'membership_plan_id' => $childMembership->membership_plan_id,
                    'start_date' => $childMembership->start_date,
                    'end_date' => $childMembership->end_date,
                    'grace_end_date' => $childMembership->grace_end_date,
                    'status' => $childMembership->status,
                ]);

                $childMembership->start_date = $startDate;
                $childMembership->end_date = $endDate;
                $childMembership->grace_end_date = $graceEndDate;
                $childMembership->status = 'active';
                $childMembership->save();
            }
        }

        // Save payment history (admin entered)
        $check_date = null;
        if (!empty($request->check_date)) {
            $check_date = Carbon::createFromFormat('m-d-Y', $request->check_date)->format('Y-m-d');
        }
       $paymentInfo =   PaymentHistory::create([
            'user_id' => $membership->user_id,
            'membership_plan_id' => $membership->membership_plan_id,
            'payment_gateway' => $request->payment_gateway ?? 'manual',
            'notes' => $request->admin_notes,
            'transaction_id' => $request->transaction_id ?? ' ',
            'check_number' => $request->check_number ?? ' ',
            'check_number' => $request->check_number ?? ' ',
            'card_number' => $request->card_number ?? ' ',
            'cash_amount' => $request->cash_amount ?? ' ',
            'card_amount' => $request->card_amount ?? ' ',
            'toward_donation' => $request->toward_donation ?? ' ',
            'toward_event' => $request->toward_event ?? ' ',
            'toward_store' => $request->toward_store ?? ' ',
            'miscellaneous' => $request->miscellaneous ?? ' ',
            'check_date' => $check_date ?: null,
            'check_amount' => $request->check_amount ?? '00.00',
            'amount' => $request->renew_amount ?? '',
            'currency' => $request->currency ?? 'USD',
            'status' => $request->status ?? 'completed',
            'paid_at' => $paid_at,

        ]);

        // Email user about renewal

        $user = User::find($membership->user_id);
        $plan = Subscription::find($membership->membership_plan_id);
        \Mail::to($user->email)->send(new \App\Mail\MembershipRenewedMail($membership, $plan,$paymentInfo));

        DB::commit();

        // return redirect()->back()->with('success','Membership renewed successfully by admin!');
        return response()->json([
            'success' => true,
            'message' => 'Membership renewed successfully by admin!',
            'membership' => $membership
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function userDelete($id){
    $user = User::find($id);
    // dd($user->memberships);
    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'User not found'
        ], 404);
    }

    try {
        // ✅ UserMembership + PaymentHistories
        foreach ($user->memberships as $membership) {
            $membership->paymentHistories()->delete();
            $membership->delete();
        }

        // ✅ PaymentHistories direct (agar extra rows ho to)
        PaymentHistory::where('user_id', $user->id)->delete();

        // ✅ Event Orders
        EventOrder::where('user_id', $user->id)->delete();

        // ✅ Orders + OrderItems
        foreach ($user->orders as $order) {
            OrderItem::where('order_id', $order->id)->delete();
            $order->delete();
        }

        // ✅ Transactions
        Transactions::where('user_id', $user->id)->delete();

        // ✅ Addresses
        $user->addresses()->delete();

        // ✅ Alt Contacts
        $user->altContactInfos()->delete();

        // ✅ Surnames
        $user->surnames()->delete();

        // ✅ Member Settings
        $user->memberSettings()->delete();

        // ✅ Family Members (agar child users hain to unko bhi delete karna hai)
        foreach ($user->familyMembers as $familyMember) {
            $this->userDelete($familyMember->id); // recursive delete
        }

        // ✅ Finally user delete
        $user->delete();
        return redirect()->back()->with('success','User and related data deleted successfully');
        // return response()->json([
        //     'status' => true,
        //     'message' => 'User and related data deleted successfully'
        // ]);

    } catch (\Exception $e) {
        return redirect()->back()->with('error',$e->getMessage());
        // return response()->json([
        //     'status' => false,
        //     'message' => 'Error: ' . $e->getMessage()
        // ], 500);
    }
}

public function getPaymentUpdate(Request $request, PaymentHistory $payment){
   
    // Find the payment record
    $userAuth = auth()->user();
    $paymentData = PaymentHistory::find($request->id);

    if (!$paymentData) {
        return back()->with('error', 'Payment record not found.');
    }

    // Convert paid_at from MM-DD-YYYY to Y-m-d
    if ($request->filled('paid_at')) {
        $request->merge([
            'paid_at' => \Carbon\Carbon::createFromFormat('m-d-Y', $request->paid_at)->format('Y-m-d')
        ]);
    }

    // Convert check_date from MM-DD-YYYY to Y-m-d
    if ($request->filled('check_date')) {
        $request->merge([
            'check_date' => \Carbon\Carbon::createFromFormat('m-d-Y', $request->check_date)->format('Y-m-d')
        ]);
    }

    // Validate the request
    $request->validate([
        'payment_gateway' => 'nullable|string',
        'paypal_capture_id' => 'nullable|string',
        'card_number' => 'nullable|string',
        'card_amount' => 'nullable|numeric',
        'cash_amount' => 'nullable|numeric',
        'check_number' => 'nullable|string',
        'check_amount' => 'nullable|numeric',
        'check_date' => 'nullable|string',
        'amount' => 'nullable|numeric',
        'toward_donation' => 'nullable|numeric',
        'toward_event' => 'nullable|numeric',
        'toward_store' => 'nullable|numeric',
        'miscellaneous' => 'nullable|numeric',
        'payment_status' => 'nullable|string',
        'paid_at' => 'nullable|date',
    ]);

    // Update the payment
    // dd($request->all());
    $request->merge(['last_update' => $userAuth->name]);
    $paymentData->update($request->all());

    return back()->with('success', 'Payment details updated successfully!');
}
 
}
