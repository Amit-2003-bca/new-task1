<?php

namespace App\Http\Controllers\Admin\Ecommerce;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Transactions;
use App\Models\OrderItem;
use Illuminate\Support\Str;
use DB;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class OrderController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:store-order-view', ['only' => ['getOrderPayment']]);
        
    }
    public function index()
    {
        $orders = Order::with(['user', 'address', 'orderItems.product'])->get();
        return view('admin.ecommerce.orders.index', compact('orders'));
    }
    


    public function create()
    {
        return view('admin.ecommerce.orders.create');
    }

    public function store(Request $request)
    {
        // Validate and store the brand
        $request->validate([
            'name' => 'required|string|max:255',
            // Other validation rules
        ]);
        
        Product::create($request->all());
        return redirect()->route('admin.ecommerce.orders.index');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.ecommerce.orders.show', compact('brand'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.ecommerce.orders.edit', compact('brand'));
    }

    public function update(Request $request, $id)
    {
        // Validate and update the brand
        $request->validate([
            'name' => 'required|string|max:255',
            // Other validation rules
        ]);
        
        $product = Product::findOrFail($id);
        $product->update($request->all());
        return redirect()->route('admin.ecommerce.orders.index');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('admin.ecommerce.orders.index');
    }
public function getOrderPayment(Request $request){
    $users = User::all();
    $products = Product::all();

    $query = Transactions::with(['user','order','order.orderItems.product'])
        ->select(
            'id','user_id','order_id','payment_gateway','transaction_id','currency','status',
            'paid_at','card_number','check_number','admin_notes','by_admin', 'check_date','check_amount',
            'card_amount','cash_amount','toward_membership','toward_donation','toward_event','miscellaneous','last_update',
            DB::raw('SUM(amount) as total_payment')
        )
        ->groupBy('user_id', 'order_id', 'payment_gateway', 'transaction_id', 'currency', 'status', 'paid_at')
        ->latest();

    // Date filter
    if ($request->filled('from_date') && $request->filled('to_date')) {
        try {
            $from = \Carbon\Carbon::createFromFormat('m-d-Y', $request->from_date)->startOfDay();
            $to   = \Carbon\Carbon::createFromFormat('m-d-Y', $request->to_date)->endOfDay();
            $query->whereBetween('paid_at', [$from, $to]);
        } catch (\Exception $e) {
            return back()->with('error', 'Invalid date format. Please use MM-DD-YYYY.');
        }
    }

    // Product filter
    if ($request->filled('product_id')) {
        $query->whereHas('order.orderItems.product', function ($q) use ($request) {
            $q->where('products.id', $request->product_id);
        });
    }

    // Search filter (by transaction_id or user name)
   if ($request->filled('search')) {
    $search = $request->search;
    $query->where(function($q) use ($search) {
        $q->where('transaction_id', 'like', "%{$search}%")
          ->orWhereHas('user', function($u) use ($search) {
              $u->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', "%{$search}%");
          });
    });
}

    // Per page
    $perPage = $request->get('per_page', 10);

    $payments = $query->paginate($perPage)->appends($request->query());

    return view('admin.payment_history.order', compact('payments','users','products'));
}

    public function getOrderPayment_working(Request $request){
        $users = User::all();
        $products = Product::all();
         $query = Transactions::with(['user','order','order.orderItems.product'])
        ->select('id','user_id','order_id','payment_gateway','transaction_id','currency','status',
        'paid_at','card_number','check_number','admin_notes','by_admin', 'check_date','check_amount',
        'card_amount','cash_amount','toward_membership','toward_donation','toward_event','miscellaneous','last_update',
         DB::raw('SUM(amount) as total_payment'))
       ->groupBy('user_id', 'order_id', 'payment_gateway', 'transaction_id', 'currency', 'status', 'paid_at')
        ->latest();
          if ($request->filled('from_date') && $request->filled('to_date')) {
        try {
            $from = \Carbon\Carbon::createFromFormat('m-d-Y', $request->from_date)->startOfDay();
            $to   = \Carbon\Carbon::createFromFormat('m-d-Y', $request->to_date)->endOfDay();

            $query->whereBetween('paid_at', [$from, $to]);
        } catch (\Exception $e) {
            return back()->with('error', 'Invalid date format. Please use MM-DD-YYYY.');
        }
    }

     if ($request->filled('product_id')) {
        $query->whereHas('order.orderItems.product', function ($q) use ($request) {
            $q->where('products.id', $request->product_id);
        });
    }

        $payments = $query->get();
        // dd($payments);
        return view('admin.payment_history.order',compact('payments','users','products'));
    }

    public function exportOrderPayments(Request $request)
{
    $query = Transactions::with(['user','order','order.orderItems.product'])
        ->select(
            'user_id','order_id','payment_gateway','transaction_id','card_number','check_number',
            'currency','status','paid_at','admin_notes','check_date',
            'check_amount','card_amount','cash_amount',
            'toward_membership','toward_donation','toward_event','miscellaneous',
            DB::raw('SUM(amount) as total_payment')
        )
        ->groupBy('user_id', 'order_id', 'payment_gateway', 'transaction_id', 'currency', 'status', 'paid_at');

    // ✅ Date filter
    if ($request->filled('from_date')) {
        $from = \Carbon\Carbon::createFromFormat('m-d-Y', $request->from_date)->startOfDay();
        $query->whereDate('paid_at', '>=', $from);
    }

    if ($request->filled('to_date')) {
        $to = \Carbon\Carbon::createFromFormat('m-d-Y', $request->to_date)->endOfDay();
        $query->whereDate('paid_at', '<=', $to);
    }

    // ✅ Product filter
    if ($request->filled('product_id')) {
        $query->whereHas('order.orderItems.product', function($q) use ($request) {
            $q->where('products.id', $request->product_id);
        });
    }

     if ($request->filled('search')) {
    $search = $request->search;
    $query->where(function($q) use ($search) {
        $q->where('transaction_id', 'like', "%{$search}%")
          ->orWhereHas('user', function($u) use ($search) {
              $u->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', "%{$search}%");
          });
    });
}

    $payments = $query->latest()->get();

    $response = new StreamedResponse(function() use ($payments) {
        $handle = fopen('php://output', 'w');

        // CSV Header
        fputcsv($handle, [
            'User Name','User Email', 'Order ID', 'Total Payment','Payment Method', 'Transaction ID', 'Card Number','Check Number',
            'Currency', 'Status', 'Payment Date' ,'Check Date','Check Amount ($)','Cash Amount ($)','Card Amount ($)',
            'Toward Membership ($)','Toward Event ($)','Toward Donation ($)','Miscellaneous ($)','Notes'
        ]);

        // CSV Data
        foreach ($payments as $payment) {
            $check_date = $payment->check_date ? \Carbon\Carbon::parse($payment->check_date)->format('m-d-Y') : '';
            $paid_date  = $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('m-d-Y') : '';

            fputcsv($handle, [
                $payment->user ? $payment->user->prefix.' '.$payment->user->first_name.' '.$payment->user->last_name : ' ',
                $payment->user ? $payment->user->email : ' ',
                $payment->order_id ?? ' ',
                '$' . number_format($payment->total_payment, 2),
                $payment->payment_gateway ?? ' ',
                $payment->transaction_id ?? ' ',
                $payment->card_number ?? ' ',
                $payment->check_number ?? ' ',
                $payment->currency ?? 'USD',
                $payment->status ?? ' ',
                $paid_date,
                $check_date,
                $payment->check_amount ?? ' ',
                $payment->cash_amount ?? ' ',
                $payment->card_amount ?? ' ',
                $payment->toward_membership ?? ' ',
                $payment->toward_event ?? ' ',
                $payment->toward_donation ?? ' ',
                $payment->miscellaneous ?? ' ',
                $payment->admin_notes ?? ' ',
            ]);
        }

        fclose($handle);
    });

    $fileName = 'order_payments_' . date('Y-m-d_H-i-s') . '.csv';
    $response->headers->set('Content-Type', 'text/csv');
    $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');

    return $response;
}


    public function exportOrderPayments_withoutFilter()
{
    $payments = Transactions::with(['user','order','order.orderItems.product'])
        ->select('user_id','order_id','payment_gateway','transaction_id','card_number','check_number','currency','status','paid_at','admin_notes',
        'check_date',
        'check_amount',
        'card_amount',
        'cash_amount',
        'toward_membership',
        'toward_donation',
        'toward_event',
        'miscellaneous',
            DB::raw('SUM(amount) as total_payment'))
        ->groupBy('user_id', 'order_id', 'payment_gateway', 'transaction_id', 'currency', 'status', 'paid_at')
        ->latest()
        ->get();

    $response = new StreamedResponse(function() use ($payments) {
        $handle = fopen('php://output', 'w');

        // CSV Header
        fputcsv($handle, [
            'User Name','User Email', 'Order ID', 'Total Payment','Payment Method', 'Transaction ID', 'Card Number','Check Number', 'Currency', 'Status', 'Payment Date' ,
            'Check Date',
            'Check Amount ($)',
            'Cash Amount ($)',
            'Card Amount ($)',
            'Toward Membership ($)',
            'Toward Event ($)',
            'Toward Donation ($)',
            'Miscellaneous ($)',
            'Notes'
        ]);

        // CSV Data
        foreach ($payments as $payment) {
            $check_date = $payment->check_date ? \Carbon\Carbon::parse($payment->check_date)->format('m-d-Y') : '';
            fputcsv($handle, [
                $payment->user ? $payment->user->prefix.' '.$payment->user->first_name.' '.$payment->user->last_name : ' ',
                $payment->user ? $payment->user->email : ' ',
                $payment->order_id ?? ' ',
                '$' . number_format($payment->total_payment, 2),
                $payment->payment_gateway ?? ' ',
                $payment->transaction_id ?? ' ',
                $payment->card_number ?? ' ',
                $payment->check_number ?? ' ',
                $payment->currency ?? 'USD',
                $payment->status ?? ' ',
                \Carbon\Carbon::parse($payment->paid_at)->format('m/d/Y'),
                $check_date ?? ' ',
                $payment->check_amount ?? ' ',
                $payment->cash_amount ?? ' ',
                $payment->card_amount ?? ' ',
                $payment->toward_membership ?? ' ',
                $payment->toward_event ?? ' ',
                $payment->toward_donation ?? ' ',
                $payment->miscellaneous ?? ' ',
                $payment->admin_notes ?? ' ',
            ]);
        }

        fclose($handle);
    });
    $fileName = 'order_payments' . date('Y-m-d_H-i-s') . '.csv';
    $response->headers->set('Content-Type', 'text/csv');
    $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');

    return $response;
}

public function storeProductSaleFromAdmin(Request $request)
{
    // dd($request->all());
    $request->validate([
        'user_type'         => 'required|in:new,existing',
        'product_id'        => 'required|array|min:1',
        'product_id.*'      => 'required|exists:products,id',
        'quantity'          => 'required|array|min:1',
        'quantity.*'        => 'required|integer|min:1',
        'price'             => 'required|array|min:1',
        'price.*'           => 'required|numeric|min:0',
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
        'paid_at'           => 'required|date_format:m-d-Y',
        'admin_notes'       => 'nullable|string',

        // Existing user
        'existing_user_id'  => 'nullable|exists:users,id',

        // New user fields
        'first_name'        => 'nullable|string',
        'last_name'         => 'nullable|string',
        'email' => [
        'required',
        'email',
            
    ],
        'username'          => [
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
         'postal_code' => ['required', 'regex:/^\d{5}(-\d{4})?$/'],
        'address1'          => 'nullable|string',
        'card_number'       => 'nullable|string|max:16',
        'check_number'      => 'nullable|string|max:16',
    ], [
       'username.required_if' => 'Username is required for new users.',
        'username.unique' => 'Username already exists.',
        'email.regex' => 'Enter a valid email (e.g., user@gmail.com, user@yahoo.com, user@domain.in).',
		'phone.regex' => 'Enter a valid phone number (e.g., 1234567890 or (123) 456-7890).',
		'postal_code.regex' => 'Enter a valid Postal code (e.g., 12345 or 12345-6789).',
    ]);

    DB::beginTransaction();

    try {
        // ✅ Step 1: User create/update
        if ($request->user_type === 'existing') {
            $userId = $request->existing_user_id;
        } else {
            $user = User::create([
                'first_name'    => $request->first_name,
                'last_name'     => $request->last_name,
                'email'         => $request->email,
                'username'      => $request->username,
                'mobile_number' => $request->phone,
                'city' => $request->new_user_city ?? $request->city,
                'state' =>$request->new_user_state ?? $request->state,
                'country' => $request->new_user_country ?? $request->country,
                'address'       => $request->address1,
                'password'      => \Hash::make('Scchs@12345'), // default password
            ]);
            $userId = $user->id;
        }

        $paid_at = Carbon::createFromFormat('m-d-Y', $request->paid_at)->format('Y-m-d');

        // ✅ Step 2: Order create
        $order = Order::create([
            'user_id'        => $userId,
            'order_status'   => 1, // paid
            'order_amount'   => 0,
            'payment_gateway'=> $request->payment_gateway,
            'admin_notes'    => $request->admin_notes,
            'paid_at'        => $paid_at,
        ]);

        $grandTotal   = 0;
        $shippingCost = 0;

        // ✅ Step 3: Loop through products
        foreach ($request->product_id as $index => $productId) {
            $product = Product::lockForUpdate()->findOrFail($productId);
            $qty   = $request->quantity[$index] ?? 1;
            $price = $request->price[$index] ?? $product->price;
            

            if ($product->quantity < $qty) {
                throw new \Exception("Not enough stock for {$product->product_name}");
            }

            $linePrice = $price * $qty;
            $grandTotal += $linePrice;
            $shippingCost += 0.0;
           
            OrderItem::create([
                'order_id'       => $order->id,
                'product_id'     => $product->id,
                'qty'            => $qty,
                'tax'            => $product->additional_tax,
                'total_price'    => $linePrice,
                'sale_price'     => $price,
                'delivery_status'=> 1,
            ]);

            // ✅ stock reduce
            $product->decrement('quantity', $qty);
        }
       
        $finalAmount = $request->total_amount;
         
        $order->update([
            'order_amount' => $finalAmount,
            'shipping_cost'=> $shippingCost,
            'total_price'  => $grandTotal,
        ]);

        // ✅ Optional: Save transaction
        $by_admin = 1;
        // dd($by_admin);
        $check_date = null;
        if (!empty($request->check_date)) {
            $check_date = Carbon::createFromFormat('m-d-Y', $request->check_date)->format('Y-m-d');
        }
       $tran = Transactions::create([
            'user_id'         => $userId,
            'order_id'        => $order->id,
            'payment_gateway' => $request->payment_gateway,
            'card_number' => $request->card_number,
            'check_number' => $request->check_number,

            'cash_amount' => $request->cash_amount ?? ' ',
            'card_amount' => $request->card_amount ?? ' ',
            'toward_membership' => $request->toward_membership ?? ' ',
            'toward_donation' => $request->toward_donation ?? ' ',
            'toward_store' => $request->toward_store ?? ' ',
            'miscellaneous' => $request->miscellaneous ?? ' ',
			'check_date' => $check_date ?: null,
            'check_amount' => $request->check_amount ?? '00.00',

            'admin_notes' => $request->admin_notes,
            'amount'          => $finalAmount,
            'status'          => 'completed',
            'by_admin'          => $by_admin,
            'paid_at'        => $paid_at,
        ]);
// dd($tran);
        // ✅ Email send
        // if (!empty($request->email)) {
        //     Mail::to($request->email)->send(new OrderConfirmationMail(User::find($userId), $order));
        // }

        DB::commit();
            return response()->json([
                'status'  => 'success',
                'message' => 'Product sale completed successfully'
            ], 200);

            } catch (\Throwable $e) {
                DB::rollBack();
                return response()->json([
                    'status'  => 'error',
                    'message' => $e->getMessage()
                ], 500);
            }
}

public function getOrderPaymentUpdate(Request $request){
   
    // Find the payment record
    // dd($request->id);
    $authName = auth()->user()->name;
    $paymentData = Transactions::find($request->id);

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
    // dd($request->all());
    // Validate the request
    $request->validate([
        'payment_gateway' => 'nullable|string',
        'transaction_id' => 'nullable|string',
        'card_number' => 'nullable|string',
        'card_amount' => 'nullable|numeric',
        'cash_amount' => 'nullable|numeric',
        'check_number' => 'nullable|string',
        'check_amount' => 'nullable|numeric',
        'check_date' => 'nullable|string',
        'amount' => 'nullable|numeric',
        'toward_donation' => 'nullable|numeric',
        'toward_event' => 'nullable|numeric',
        'toward_membership' => 'nullable|numeric',
        'miscellaneous' => 'nullable|numeric',
        'payment_status' => 'nullable|string',
        'paid_at' => 'nullable|date',
    ]);

    // Update the payment
    // dd($request->all());
        $request->merge([
        'last_update' => $authName
    ]);
    $paymentData->update($request->all());
    

    return back()->with('success', 'Payment details updated successfully!');
}

}
