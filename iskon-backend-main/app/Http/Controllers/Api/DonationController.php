<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use App\Models\Donation;
use App\Models\User;
use App\Models\DonationPayment;
use App\Mail\DonationReceiptMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Response;
use Hash;
use Khsing\World\World;
use Symfony\Component\HttpFoundation\StreamedResponse;


class DonationController extends Controller
{

	
	public function index(Request $request)
	{

		
		// dd($request->start_date);
		// $query = Donation::where('payment_status', 'COMPLETED');
		$query = Donation::with('user');
		
		try {
			
			if ($request->filled('email')) {
				$query->where('email', 'LIKE', '%' . $request->email . '%');
			}

			if ($request->has('payment_type') && $request->payment_type != '') {
				if ($request->payment_status == 'all_except_voided') {
					$query->where('payment_type', '!=', 'voided');
				} else {
					$query->where('payment_type', $request->payment_type);
				}
			}
			// if ($request->start_date && $request->end_date) {
			// 	$startDate = Carbon::createFromFormat('m-d-Y', $request->start_date)->startOfDay();
			// 	$endDate = Carbon::createFromFormat('m-d-Y', $request->end_date)->endOfDay();
			// 	$query->whereBetween('paid_date', [
			// 		$startDate->format('Y-m-d'), 
			// 		$endDate->format('Y-m-d')
			// 	]);
			// } elseif ($request->start_date) {
			// 	// Only start date provided, filter by that full day
			// 	$start = Carbon::createFromFormat('m-d-Y', $request->start_date);
			// 	$query->whereDate('paid_date', $start->format('Y-m-d'));
			// }
			if ($request->filled('start_date') && $request->filled('end_date')) {

    $startDate = Carbon::parse($request->start_date)->startOfDay();
    $endDate   = Carbon::parse($request->end_date)->endOfDay();

    $query->whereBetween('paid_date', [$startDate, $endDate]);

} elseif ($request->filled('start_date')) {

    $startDate = Carbon::parse($request->start_date)->startOfDay();

    $query->whereBetween('paid_date', [
        $startDate,
        $startDate->copy()->endOfDay()
    ]);
}
		} catch (\Exception $e) {
			return redirect()->back()->with('error', 'Invalid date format. Use MM-DD-YYYY.');
		}

		//$data = $query->orderByDesc('created_at')->get();
		$perPage = $request->input('per_page', 60);   
		$data = $query
        ->orderByDesc('created_at')
        ->paginate($perPage)
        ->appends($request->all());
		// dd($data); 
		// $data = $query->orderByDesc('created_at')->paginate($perPage)->appends($request->all());
		$users = User::all();
	
		return view('admin.donation.index', compact('data','users'));
	}
     public function store(Request $request)
    {
		//  dd($request->all());
        $validated = $request->validate([
			'donation_type' => 'nullable|string',
            'full_name'       => 'required|string',
            'email'            => 'required|email',
            'phone'            => 'nullable|string',
            'purpose'            => 'nullable|string',
            'donation_amount'  => 'required|numeric',
            'donation_type'    => 'nullable|string',
            'transaction_id'   => 'nullable|string|unique:donations,transaction_id',
            'payment_status'   => 'nullable|string',
            'payload' => 'nullable|json',
        ]);

        //$validated['user_id'] = $request->user()->id ?? null;
		  $validated['user_id'] = optional($request->user())->id;
				if (strtolower($validated['payment_status']) !== 'success') {
					return response()->json([
						'isSuccess' => false,
						'message'   => 'Payment is not completed. Donation cannot be recorded.',
					], 422); // Unprocessable Entity
				}
        
		       $validated['paid_date'] = $validated['paid_date'] ?? now();
			  try {
						DB::beginTransaction();

						$donation = Donation::create($validated);

						DB::commit();
						//  Mail::to($donation->email)->send(new DonationReceiptMail($donation));
					return response()->json([
						'isSuccess' => true,
						'data'      => $donation,
						'message'   => 'Donation recorded successfully.'
					], 201);

				} catch (\Throwable $e) {
					DB::rollBack();
					Log::error('Donation store failed', [
						'error' => $e->getMessage(),
						'input' => $validated,
					]);

					return response()->json([
						'isSuccess' => false,
						'message'   => $e->getMessage(),
					], 500);
				}
			}


			public function guestUserDonationStore(Request $request)
    {
		//  dd($request->all());
        $validated = $request->validate([
			'donation_type' => 'nullable|string',
            'full_name'       => 'required|string',
            'email'            => 'required|email',
            'phone'            => 'nullable|string',
            'purpose'            => 'nullable|string',
            'donation_amount'  => 'required|numeric',
            'donation_type'    => 'nullable|string',
            'transaction_id'   => 'nullable|string|unique:donations,transaction_id',
            'payment_status'   => 'nullable|string',
            'payload' => 'nullable|json',
        ]);

				if (strtolower($validated['payment_status']) !== 'success') {
					return response()->json([
						'isSuccess' => false,
						'message'   => 'Payment is not completed. Donation cannot be recorded.',
					], 422); // Unprocessable Entity
				}
        
		       $validated['paid_date'] = $validated['paid_date'] ?? now();
			  try {
						DB::beginTransaction();

						$donation = Donation::create($validated);

						DB::commit();
						//  Mail::to($donation->email)->send(new DonationReceiptMail($donation));
					return response()->json([
						'isSuccess' => true,
						'data'      => $donation,
						'message'   => 'Donation recorded successfully.'
					], 201);

				} catch (\Throwable $e) {
					DB::rollBack();
					Log::error('Donation store failed', [
						'error' => $e->getMessage(),
						'input' => $validated,
					]);

					return response()->json([
						'isSuccess' => false,
						'message'   => $e->getMessage(),
					], 500);
				}
			}

				public function updateAmount(Request $request, $id)
				{
					$request->validate([
						'paid_amount' => 'required|numeric|min:0'
					]);

					$donation = Donation::findOrFail($id);

					// Step 1: Update with new amount
					$donation->paid_amount = (float) $request->paid_amount;

					// Step 2: Check status based on new paid amount
					$donationAmount = (float) $donation->donation_amount;
					$paidAmount = $donation->paid_amount;

					if ($paidAmount <= 0) {
						$donation->payment_status = 'new';
					} elseif ($paidAmount >= $donationAmount) {
						$donation->payment_status = 'completed';
					} else {
						$donation->payment_status = 'updated';
					}

					$donation->save();

					return response()->json(['success' => true, 'message' => 'Amount updated successfully.']);
				}
			public function donationUpdate(Request $request)
					{
						try {
						 $user = auth()->user();
						 
						$request->validate([
							'id' => 'required|exists:donations,id',
							'paid_amount' => 'nullable|numeric|min:0',
							'transaction_id' => 'nullable|string',
							'card_number' => 'nullable|string',
							'card_amount' => 'nullable|numeric',
							'cash_amount' => 'nullable|numeric',
							'check_number' => 'nullable|string',
							'check_amount' => 'nullable|numeric',
							'check_date' => 'nullable|string',
							'donation_amount' => 'nullable|numeric',
							'toward_membership' => 'nullable|numeric',
							'toward_event' => 'nullable|numeric',
							'toward_store' => 'nullable|numeric',
							'miscellaneous' => 'nullable|numeric',
							'payment_gateway' => 'nullable|string',
							'paid_date' => 'nullable|date',
							'last_update' => 'nullable',
						]);

						// Get the donation record
						// dd($request->id);
						$donation = Donation::findOrFail($request->id);
						// dd($donation);
						// Update donation amounts
					
						$donation->paid_amount = $request->donation_amount ?? $donation->donation_amount;
						$donation->donation_amount = $request->donation_amount ?? $donation->donation_amount;
						$donation->toward_membership = $request->toward_membership ?? $donation->toward_membership;
						$donation->toward_event = $request->toward_event ?? $donation->toward_event;
						$donation->toward_store = $request->toward_store ?? $donation->toward_store;
						$donation->miscellaneous = $request->miscellaneous ?? $donation->miscellaneous;

						// Update payment details
						$donation->payment_status = $request->payment_gateway ?? $donation->payment_status;
						$donation->transaction_id = $request->transaction_id ?? $donation->transaction_id;
						$donation->card_number = $request->card_number ?? $donation->card_number;
						$donation->card_amount = $request->card_amount ?? $donation->card_amount;
						$donation->cash_amount = $request->cash_amount ?? $donation->cash_amount;
						$donation->check_number = $request->check_number ?? $donation->check_number;
						$donation->check_amount = $request->check_amount ?? $donation->check_amount;
						$donation->check_date = $request->check_date ?? $donation->check_date;
						$donation->paid_date = $request->paid_date 
						? Carbon::createFromFormat('m-d-Y', $request->paid_date)->format('Y-m-d')
						: $donation->paid_date;
						// Update payment type based on paid amount
						$donationAmount = (float) $donation->donation_amount;
						$paidAmount = (float) $donation->paid_amount;
						
						if ($paidAmount == 0) {
							$donation->payment_type = 'new';
						} elseif ($paidAmount >= $donationAmount) {
							$donation->payment_type = 'completed';
						} else {
							$donation->payment_type = 'updated';
						}
						
						$donation->last_update = $user->name;
						$donation->save();
						return back()->with('success', 'Donation updated successfully.');
						// return response()->json([
						// 	'success' => true,
						// 	'message' => 'Donation updated successfully.',
						// 	'donation' => $donation
						// ]);

											} catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
							// Handle case where the donation is not found
							return back()->with('error', 'Donation record not found.');
						} catch (\Illuminate\Validation\ValidationException $e) {
							// Handle validation errors
							return back()->withErrors($e->errors());
						} catch (\Exception $e) {
							// Handle any other errors
							return back()->with('error', 'An unexpected error occurred. Please try again.');
						}
					}




			public function handleWebhook(Request $request)
			{
				$payload = $request->all();
				Log::info('PayPal Webhook Received:', $payload);

				$eventType = $payload['event_type'] ?? null;

				switch ($eventType) {
					case 'PAYMENT.SALE.COMPLETED':
						$resource = $payload['resource'];

						$subscriptionId = $resource['billing_agreement_id'] ?? null;
						$transactionId = $resource['id'] ?? null;
						$amount = $resource['amount']['total'] ?? 0;
						$currency = $resource['amount']['currency'] ?? 'USD';

						// ✅ Get the email using the stored subscription ID
						$existingDonation = Donation::where('subscription_id', $subscriptionId)->first();
						$email = $existingDonation?->email ?? 'unknown@example.com';
						
						// Check duplicate
						if (!Donation::where('transaction_id', $transactionId)->exists()) {
							Donation::create([
								'subscription_id' => $subscriptionId,
								'transaction_id' => $transactionId,
								'donation_amount' => $amount,
								'payment_status' => 'completed',
								'currency' => $currency,
								'email' => $email, // You can map this using subscription_id if stored before
							]);
						}

						break;

					case 'BILLING.SUBSCRIPTION.CANCELLED':
						$subscriptionId = $payload['resource']['id'];
						Donation::where('subscription_id', $subscriptionId)->update([
							'payment_status' => 'cancelled',
						]);
						break;

					default:
						Log::info('Unhandled PayPal Event:', ['event_type' => $eventType]);
				}

				return response()->json(['status' => 'success']);
			}

			

public function export(Request $request)
{
    $query = Donation::query();

    // ---- filters same rahenge ----
    if ($request->filled('email')) {
        $query->where('email', 'LIKE', '%' . $request->email . '%');
    }

    if ($request->filled('payment_type')) {
        if ($request->payment_type === 'all_except_voided') {
            $query->where('payment_type', '!=', 'voided');
        } else {
            $query->where('payment_type', $request->payment_type);
        }
    }

    if ($request->filled('payment_status')) {
        $query->where('payment_status', $request->payment_status);
    }

    if ($request->start_date && $request->end_date) {
        $startDate = Carbon::createFromFormat('m-d-Y', $request->start_date)->startOfDay();
        $endDate   = Carbon::createFromFormat('m-d-Y', $request->end_date)->endOfDay();
        $query->whereBetween('paid_date', [$startDate, $endDate]);
    }

    $donations = $query->orderByDesc('created_at')->get();

    $headers = [
        'Content-Type'        => 'text/csv',
        'Content-Disposition' => 'attachment; filename=donations_' . now()->format('Ymd_His') . '.csv',
    ];

    $columns = [
        'Donor First Name', 'Last Name', 'Donation Amount($)', 'Paid Amount($)', 'Balance($)',
        'Email','Phone','Address1','Address2','City','State','Postal Code','Country',
        'Status','Date','Payment Method','Transaction ID','Card Number','Check Number',
        'Check Date','Check Amount ($)','Cash Amount ($)','Card Amount ($)',
        'Toward Membership ($)','Toward Event ($)','Toward Store ($)',
        'Miscellaneous ($)','Notes'
    ];

    return response()->stream(function () use ($donations, $columns) {
        $handle = fopen('php://output', 'w');
        fputcsv($handle, $columns);

        foreach ($donations as $donation) {
            fputcsv($handle, [
                $donation->first_name ?? '',
                $donation->last_name ?? '',
                $donation->donation_amount,
                $donation->paid_amount,
                (float)$donation->donation_amount - (float)($donation->paid_amount ?? 0),
                $donation->email ?? '',
                $donation->phone ?? '',
                $donation->address1 ?? '',
                $donation->address2 ?? '',
                $donation->city ?? '',
                $donation->state ?? '',
                $donation->postal_code ?? '',
                $donation->country ?? '',
                ucfirst($donation->payment_status),
                $donation->paid_date ? Carbon::parse($donation->paid_date)->format('m-d-Y') : '',
                $donation->payment_type ?? '',
                $donation->transaction_id ?? '',
                $donation->card_number ?? '',
                $donation->check_number ?? '',
                $donation->check_date ? Carbon::parse($donation->check_date)->format('m-d-Y') : '',
                $donation->check_amount ?? '',
                $donation->cash_amount ?? '',
                $donation->card_amount ?? '',
                $donation->toward_membership ?? '',
                $donation->toward_event ?? '',
                $donation->toward_store ?? '',
                $donation->miscellaneous ?? '',
                $donation->comment ?? ''
            ]);
        }

        fclose($handle);
    }, 200, $headers);
}

					public function export_old(Request $request)
					{
						$query = Donation::query();

						try {
							// Filter by email
							if ($request->filled('email')) {
								$query->where('email', 'LIKE', '%' . $request->email . '%');
							}

							// Filter by payment type
							if ($request->has('payment_type') && $request->payment_type != '') {
								if ($request->payment_type === 'all_except_voided') {
									$query->where('payment_type', '!=', 'voided');
								} else {
									$query->where('payment_type', $request->payment_type);
								}
							}

							// Filter by payment status
							if ($request->has('payment_status') && $request->payment_status != '') {
								$query->where('payment_status', $request->payment_status);
							}

							// Filter by date range
							if ($request->start_date && $request->end_date) {
								$startDate = Carbon::createFromFormat('m-d-Y', $request->start_date)->startOfDay();
								$endDate = Carbon::createFromFormat('m-d-Y', $request->end_date)->endOfDay();
								$query->whereBetween('paid_date', [$startDate, $endDate]);
							} elseif ($request->start_date) {
								$start = Carbon::createFromFormat('m-d-Y', $request->start_date);
								$query->whereDate('paid_date', $start->format('Y-m-d'));
							}
						} catch (\Exception $e) {
							return redirect()->back()->with('error', 'Invalid date format. Use MM-DD-YYYY.');
						}

						$donations = $query->orderByDesc('created_at')->get();
						$headers = [
								'Content-Type'        => 'text/csv',
								'Content-Disposition' => 'attachment; filename=donations_' . now()->format('Ymd_His') . '.csv',
							];
						// CSV header
						$csvHeader = [
						    'Donor First Name', 'Last Name', 'Donation Amount($)',
							'Paid Amount($)', 'Balance($)','Email','Phone','Address1','Address2','City','State','Postal Code','Country', 'Status', 'Date','Payment Method', 'Transaction ID', 'Card Number','Check Number',
							'Check Date',
							'Check Amount ($)',
							'Cash Amount ($)',
							'Card Amount ($)',
							'Toward Membership ($)',
							'Toward Event ($)',
							'Toward Store ($)',
							'Miscellaneous ($)',
							'Notes'
						];

						$rows = [];
						
						foreach ($donations as $donation) {
							$check_date = $donation->check_date ? \Carbon\Carbon::parse($donation->check_date)->format('m-d-Y') : '';
							$rows[] = [
								// $donation->id,
								$donation->first_name ?? ' ',
								$donation->last_name ?? ' ',
								$donation->donation_amount,
								$donation->paid_amount,
								(float) $donation->donation_amount - (float) ($donation->paid_amount ?? 0),
								
								$donation->email ?? ' ',
								$donation->phone ?? ' ',
								$donation->address1 ?? ' ',
								$donation->address2 ?? ' ',
								$donation->city ?? ' ',
								$donation->state ?? ' ',
								$donation->postal_code ?? ' ',
								$donation->country ?? ' ',
								ucfirst($donation->payment_status),
								$donation->paid_date ? Carbon::parse($donation->paid_date)->format('m-d-Y') : ' ',
								$donation->payment_status ?? ' ',
								$donation->transaction_id ?? ' ',
								$donation->card_number ?? ' ',
								$donation->check_number ?? ' ',

								$check_date ?? ' ',
								$donation->check_amount ?? ' ',
								$donation->cash_amount ?? ' ',
								$donation->card_amount ?? ' ',
								$donation->toward_membership ?? ' ',
								$donation->toward_event ?? ' ',
								$donation->toward_store ?? ' ',
								$donation->miscellaneous ?? ' ',
								
								$donation->comment ?? ' '
							];
						}

						// Create CSV
						$filename = 'donations_' . now()->format('Ymd_His') . '.csv';

						$handle = fopen('php://temp', 'r+');
						fputcsv($handle, $csvHeader);
						foreach ($rows as $row) {
							fputcsv($handle, $row);
						}

						rewind($handle);
						$csvContent = stream_get_contents($handle);
						fclose($handle);

						return Response::make($csvContent, 200, [
							'Content-Type' => 'text/csv',
							'Content-Disposition' => "attachment; filename={$filename}",
						]);
					}


			public function export2(Request $request)
			{
				$query = Donation::query();

				

				// Apply filters
				if ($request->has('payment_status') && $request->payment_status != '') {
					$query->where('payment_status', $request->payment_status);
				}

				if ($request->start_date && $request->end_date) {
					$startDate = Carbon::createFromFormat('m-d-Y', $request->start_date)->startOfDay();
					$endDate = Carbon::createFromFormat('m-d-Y', $request->end_date)->endOfDay();
					$query->whereBetween('created_at', [$startDate, $endDate]);
				} elseif ($request->start_date) {
					$start = Carbon::createFromFormat('m-d-Y', $request->start_date);
					$query->whereDate('created_at', $start->format('Y-m-d'));
				}

				$donations = $query->orderByDesc('created_at')->get();

				// Create CSV headers
				$csvHeader = [
					'ID', 'Donor First Name','Last Name', 'Donation Amount($)', 'Paid Amount($)', 'Balance($)', 'Status', 'Date'
				];

				$rows = [];
				foreach ($donations as $donation) {
					$rows[] = [
						$donation->id,
						$donation->first_name ?? 'N/A',
						$donation->last_name ?? 'N/A',
						$donation->donation_amount,
						$donation->paid_amount,
						(float) $donation->donation_amount - (float) ($donation->paid_amount ?? 0),
						ucfirst($donation->payment_status),
						$donation->created_at->format('m-d-Y H:i'),
					];
				}

				// Create CSV content
				$filename = 'donations_' . now()->format('Ymd_His') . '.csv';

				$handle = fopen('php://temp', 'r+');
				fputcsv($handle, $csvHeader);

				foreach ($rows as $row) {
					fputcsv($handle, $row);
				}

				rewind($handle);
				$csvContent = stream_get_contents($handle);
				fclose($handle);

				return Response::make($csvContent, 200, [
					'Content-Type' => 'text/csv',
					'Content-Disposition' => "attachment; filename={$filename}",
				]);
			}



public function import(Request $request)
{
    $request->validate([
        'csv_file' => 'required|mimes:csv,txt|max:2048',
    ]);

    $file = $request->file('csv_file');
    $handle = fopen($file, 'r');

    $header = fgetcsv($handle); // Skip header

    $rowCount = 0;
    while (($data = fgetcsv($handle)) !== false) {
		if (count(array_filter($data)) === 0) {
            break;
        }
        $rowCount++;

        [
            $user_id,
            $first_name,
            $last_name,
            $email,
            $phone,
            $donation_amount,
            $donation_type,
            $paid_amount,
            $address1,
            $address2,
            $city,
            $state,
            $postal_code,
            $country,
            $payment_status,
            $payment_type,
			$paid_date
        ] = $data;
		
		try {
        $paid_date = Carbon::createFromFormat('m-d-Y', $paid_date)->format('Y-m-d');
    } catch (\Exception $e) {
        $paid_date = null; // or handle invalid date
    }

        // Create donation entry
        Donation::create([
            'user_id'         => $user_id,
            'first_name'      => $first_name,
            'last_name'       => $last_name,
            'email'           => $email,
            'phone'           => $phone,
            'donation_amount' => $donation_amount,
            'donation_type'   => $donation_type,
            'paid_amount'     => $paid_amount,
            'address1'        => $address1,
            'address2'        => $address2,
            'city'            => $city,
            'state'           => $state,
            'postal_code'     => $postal_code,
            'country'         => $country,
            'payment_type'    => $payment_type,
            'paid_date'       => $paid_date,
            'payment_status'  => strtolower($payment_status),
        ]);
    }

    fclose($handle);

    return back()->with('success', "{$rowCount} donations imported successfully!");
}
		

public function storeFromAdmin(Request $request)
{
	// dd($request->new_postal_code);
	$userAuth = auth()->user();
    $request->validate([
        'user_type'         => 'required|in:new,existing',
        // 'event_id '   => 'required|numeric|min:0',
        'user_id '       => 'nullable|numeric|min:0',
        'qty '       => 'nullable|numeric|min:0',
        'amount	 '       => 'nullable|numeric|min:0',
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
        'paid_at'           => 'required|string',

        // Existing User
        'existing_user_id'  => 'nullable|exists:users,id',

        // New User Fields
        'first_name'        => 'nullable|string',
        'last_name'         => 'nullable|string',
        'email' => [
        'required',
        'email',
        
    ],
        'username' => [
            'required_if:user_type,new',
            'string',
            Rule::unique('users', 'username')->ignore($request->existing_user_id),
        ],
        'phone' => [
        'required',
        'regex:/^(\(\d{3}\)\s?\d{3}-\d{4}|\d{3}-\d{3}-\d{4}|\d{10})$/'
		],
        'city'              => 'nullable|string',
        'state'             => 'nullable|string',
        'new_postal_code' => ['nullable', 'regex:/^\d{5}(-\d{4})?$/'],
        'address1'          => 'nullable|string',
        'comment'           => 'nullable|string',
        'card_number'       => 'nullable|string|max:16',
        'check_number'      => 'nullable|string|max:16',
    ],[
		'username.required_if' => 'Username is required for new users.',
        'username.unique' => 'Username already exists.',
		'email.regex' => 'Enter a valid email (e.g., user@gmail.com, user@yahoo.com, user@domain.in).',
		'phone.regex' => 'Enter a valid phone number (e.g., 1234567890 or (123) 456-7890).',
		'postanew_postal_codel_code.regex' => 'Enter a valid Postal code (e.g., 12345 or 12345-6789).',
	]);

    DB::beginTransaction();

    try {
        $userId = null;
		// dd('ok');
        // Check user type
        if ($request->user_type === 'existing') {
            $userId = $request->existing_user_id;
        } else {
            // Create new user
            $user = User::create([
                'first_name'   => $request->first_name,
                'last_name'    => $request->last_name,
                'email'        => $request->email,
                'username'        => $request->username,
                'mobile_number'        => $request->phone,
                'company' => $request->organization,
                'city' => $request->new_user_city ?? $request->city,
                'state' =>$request->new_user_state ?? $request->state,
                'country' => $request->new_user_country ?? $request->country,
                'postal_code'  => $request->new_postal_code ?? $request->postal_code,
                'address'     => $request->address1,
                'last_update'     => $userAuth->name,
                'password' => Hash::make('Scchs@12345'), // or generate a random password
			],[
        // Custom error message
        'username.required_if' => 'The username field is required for new users.',
        'username.unique'      => 'This username already exists. Please choose another.',
    ]);

            $userId = $user->id;
        }
		// $paid_at   = Carbon::parse($request->paid_at)->format('Y-m-d');
		$paid_at = Carbon::createFromFormat('m-d-Y', $request->paid_at)->setTimeFrom(Carbon::now());
		
        // Create donation
		$check_date = null;
        if (!empty($request->check_date)) {
            $check_date = Carbon::createFromFormat('m-d-Y', $request->check_date)->format('Y-m-d');
        }
		
        $donation = Donation::create([
            'user_id'         => $userId,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'donation_amount' => $request->paid_amount,
            'paid_amount'     => $request->paid_amount ?? $request->donation_amount,
            'payment_status'  => $request->payment_gateway,
            'payment_type' => 'completed',
            'paid_date'       => $paid_at,
            'donation_type'   => $request->donation_type ?? 'One Time',
            'comment'         => $request->comment,
            'organization'    => $request->comment,
            'address1'        => $request->address1,
            'city'            => $request->city ?? $request->new_user_city,
            'state'           => $request->state ?? $request->new_user_state,
            'postal_code'     => $request->postal_code,
            'country'         => 'USA',
            'transaction_id'  => $request->transaction_id ?? null,
			'card_number'     => $request->card_number ?? '',
            'check_number'    => $request->check_number ?? '',

			'cash_amount' => $request->cash_amount ?? ' ',
            'card_amount' => $request->card_amount ?? ' ',
            'toward_membership' => $request->toward_membership ?? ' ',
            'toward_event' => $request->toward_event ?? ' ',
            'toward_store' => $request->toward_store ?? ' ',
            'miscellaneous' => $request->miscellaneous ?? ' ',
			'check_date' => $check_date ?: null,
            'check_amount' => $request->check_amount ?? '00.00',

            'payload'         => json_encode([
                'payment_gateway' => $request->payment_gateway,
                'card_number'     => $request->card_number,
                'check_number'    => $request->check_number
            ]),
        ]);

        DB::commit();
		Mail::to($request->email)->send(new DonationReceiptMail($donation));
        return redirect()->back()->with('success', 'Donation successfully created.');
    } catch (\Throwable $e) {
        DB::rollBack();

        return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}


public function storeFromAdmin_old(Request $request)
{
	
    $request->validate([
        'existing_user_id'  => 'nullable|exists:users,id',
        'first_name'        => 'required_without:existing_user_id|string',
        'email'             => 'required_without:existing_user_id|email',
        'donation_amount'   => 'required|numeric',
        'paid_amount'       => 'nullable|numeric',
        'payment_type'      => 'nullable|string',
        'comment'           => 'nullable|string',
    ]);

    DB::beginTransaction();
    try {
        // Handle user
        if ($request->filled('existing_user_id')) {
            $user = User::find($request->existing_user_id);
			
        } else {
            $password = "Scchs@12345";
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => Hash::make($password),
                'status' => 1,
            ]);

            // Send welcome email (optional)
            // Notification::route('mail', $user->email)
            //     ->notify(new WelcomeUserNotification($user, $password));
        }

        $donation = Donation::create([
            'user_id' => $user->id,
            'donation_amount' => $request->donation_amount,
            'paid_amount' => $request->paid_amount ?? $request->donation_amount,
            'payment_type' => $request->payment_type ?? 'completed',
            'comment' => $request->comment,
            'email' => $user->email,
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'paid_date' => now(),
        ]);

        DB::commit();

        return redirect()->route('admin.donations.index')
            ->with('success', 'Donation added successfully.');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withErrors(['error' => 'Failed: ' . $e->getMessage()]);
    }
}


public function getUserDetails($id)
{
	$user = User::select('first_name','last_name','email','mobile_number','company','country','city','state','postal_code','address','username')
	->where('status', 'unblock')
	->findOrFail($id);
	// dd($user);
    return response()->json($user);
}

public function donation_history(Request $request){
		$user = $request->user();
		 $data = Donation::where('user_id', [$user->id])
                ->where('payment_status', 'success')
                ->orderByDesc('created_at')
                ->get();
		return response()->json(['data' => $data]);
	}

}
