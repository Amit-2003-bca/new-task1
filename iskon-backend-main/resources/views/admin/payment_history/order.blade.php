@extends('admin.layouts.app')


@section('content')

    <style>
        div,
        main,
        ol,
        pre,
        span,
        ul {
            scrollbar-width: thin;
            scrollbar-color: #8e7f7f transparent !important;
        }
    </style>
    <div class="d-flex flex-column flex-column-fluid">

        <div class="custom-app-toolbar">
            <div class="left">
                <p>Orders History</p>
                <ul>
                    <li>
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                    </li>
                    <li>
                        <a href="#">Orders History</a>
                    </li>
                </ul>
            </div>

            <div class="right">
                {{-- <a href="{{ route('admin.exportOrdersPaymentHistory') }}" class="btn btn-success text-align-end  mb-3">
                    Export CSV
                </a> --}}
                <a href="{{ route('admin.exportOrdersPaymentHistory', request()->query()) }}" 
                    class="btn btn-success text-align-end mb-3">
                    Export CSV
                    </a>
                @canany(['store-order-create'])
                    <button class="btn btn-success mb-3" style="background-color:green" data-bs-toggle="modal"
                        data-bs-target="#saleProductModal">
                        <i class="fa fa-plus"></i>Create Order
                    </button>
                @endcan
            </div>
        </div>
        <div class="alert-fanding">
            <div class="alert-siding">
                <div class="alert-sining">
                    <img src="{{ asset('backend/admin/images/crissing.png') }}" alt="">
                </div>
                <div class="alert-sining1">
                    <img src="{{ asset('backend/admin/images/editing.png') }}" alt="">
                    <h3 class="text-center">Delete Account</h3>
                    <p class="text-center">You want to delete this account!!!</p>
                </div>
                <div class="alert-sining2">
                    <button>
                        <img src="{{ asset('backend/admin/images/deleting.png') }}" alt="">
                        <p>Yes, Delete Account</p>
                    </button>
                </div>
            </div>
        </div>
        <div class="app-content flex-column-fluid">
            <div class="app-container container-xxl">

                @include('admin.layouts.alert_message')
                <div class="card">
                    {{-- <form id="search_form">
                        <div class="card-header border-0 pt-6">
                            <div class="card-title">

                            </div>
                            <div class="card-toolbar">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" class="form-control form-control-solid w-250px ps-13"
                                        name="search_key" placeholder="Search Staff" onkeyup="fillter()">
                                </div>
                            </div>
                        </div>
                    </form> --}}
                    <div class="card-body pt-0" id="table">

                        
                        @php
$selectedProductName = '';
if(request('product_id')) {
    $selectedProduct = $products->firstWhere('id', request('product_id'));
    $selectedProductName = $selectedProduct ? $selectedProduct->product_name : '';
}
@endphp
<div class="mb-4">
<form method="GET" action="{{ route('admin.getOrderPayment') }}" id="productFilterForm" class="form-inline row g-2 mt-2">
    <div class="dropdown-container" style="position: relative; width: 300px;">
        <input type="text" id="productSearch" placeholder="Select Product" autocomplete="off"
               class="form-control"
               style="border-radius: 0.25rem; padding: 0.5rem; box-shadow: inset 0 1px 2px rgba(0,0,0,0.1);"
               value="{{ $selectedProductName }}" />

        <div id="productDropdown" class="dropdown-options" 
             style="position: absolute; background: white; border: 1px solid #ccc; border-radius: 0.25rem; 
                    width: 100%; max-height: 200px; overflow-y: auto; display: none; z-index: 1000; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            @foreach($products as $product)
                <div class="dropdown-item" data-value="{{ $product->id }}" 
                     style="padding: 0.5rem; cursor: pointer; border-bottom: 1px solid #f1f1f1;">
                    {{ $product->product_name }}
                </div>
            @endforeach
        </div>

        <input type="hidden" name="product_id" id="productId" value="{{ request('product_id') }}">
    </div>
</form>

                        <form method="GET" action="{{route('admin.getOrderPayment')}}" class="mt-3 d-flex gap-2">
                             <div class="col-md-2">
                            <input type="text" id="from_date" name="from_date" value="{{ request('from_date') }}" placeholder="MM-DD-YYYY" class="form-control" style="max-width: 200px;" autocomplete="off">
                             </div>
                             <div class="col-md-2">
                            <input type="text" id="to_date" name="to_date" value="{{ request('to_date') }}" placeholder="MM-DD-YYYY" class="form-control" style="max-width: 200px;" autocomplete="off">
                             </div>


                             <div class="col-md-3">
            <input type="text" name="search" class="form-control" placeholder="Search User..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-2">
            <select name="per_page" class="form-control" onchange="this.form.submit()">
                @foreach([10, 25, 50, 100] as $size)
                    <option value="{{ $size }}" {{ request('per_page', 10) == $size ? 'selected' : '' }}>
                        Show {{ $size }}
                    </option>
                @endforeach
            </select>
        </div>


                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="{{route('admin.getOrderPayment')}}" class="btn btn-secondary">Reset</a>
                        </form>
</div>

                        <table  class="table align-middle table-row-dashed fs-6 gy-5">
                            <thead style="background-color:#00315C; color: white;">
                                <tr>
                                    <th>#</th>
                                    <th>User Name</th>
                                    <th>Order ID</th>
                                    <th>Total Payment</th>
                                    <th>Transaction</th>
                                    {{-- <th>Address</th> --}}
                                    <th>Payment Date</th>
                                    {{-- <th>Currency</th> last_update --}}
                                    <th>Status</th>
                                    <th>Last Updated By</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody class="fw-semibold text-gray-600">
                                @foreach ($payments as $index => $payment)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if ($payment->user)
                                                {{ $payment->user->prefix . ' ' . $payment->user->first_name . ' ' . $payment->user->last_name }}
                                            @else
                                                --
                                            @endif
                                        </td>
                                        <td>{{ $payment->order_id ?? '--' }}</td>
                                        <td>${{ number_format($payment->total_payment, 2) }}</td>
                                        <td>
                                            @if ($payment->payment_gateway === 'check')
                                                {{ 'Check' }}
                                            @elseif($payment->payment_gateway === 'card')
                                                {{ 'Card' }}
                                            @elseif($payment->payment_gateway === 'cash')
                                                {{ 'Cash' }}
                                            @else
                                                {{ 'Online' }}
                                            @endif
                                        </td>
                                        {{-- <td>{{ $payment->user->address ?? '--' }}</td> --}}
                                        <td>{{ \Carbon\Carbon::parse($payment->paid_at)->format('m/d/Y') }}</td>
                                        {{-- <td>{{ $payment->currency ?? '--' }}</td> --}}
                                        <td>{{ $payment->status ?? '--' }}</td>
                                        <td>{{ $payment->last_update ?? '--' }}</td>
                                        <td>

                                            <button type="button" class="btn btn-sm" style="background-color: #00315C; "
                                                data-bs-toggle="modal"
                                                data-bs-target="#orderDetailModal{{ $payment->order_id }}">
                                                <i class="fa fa-eye" style="color:#ffff"></i>
                                            </button>

                                            <button type="button" class="btn btn-sm" style="background-color: #1ae94e;; "
                                                data-bs-toggle="modal"
                                                data-bs-target="#orderDetailEditModal{{ $payment->order_id }}">
                                                <i class="fa fa-edit" style="color:#ffff"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Order Detail Modal -->
                                    <!-- Order Detail Modal -->
                                    <div class="modal fade" id="orderDetailModal{{ $payment->order_id }}" tabindex="-1"
                                        aria-labelledby="orderDetailLabel{{ $payment->order_id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content shadow rounded-4">
                                                <div class="modal-header bg-primary text-white">
                                                    <h5 class="modal-title">Order Details (Order ID:
                                                        {{ $payment->order_id }})</h5>
                                                    <button type="button" class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>

                                                <div class="modal-body p-4">

                                                    {{-- User Info --}}
                                                    <div class="mb-4">
                                                        <h6 class="text-muted mb-2">Customer Info</h6>
                                                        <p><strong>User:</strong>
                                                            @if ($payment->user)
                                                                {{ $payment->user->prefix . ' ' . $payment->user->first_name . ' ' . $payment->user->last_name }}
                                                            @else
                                                                <span class="text-danger">Not Found</span>
                                                            @endif
                                                        </p>
                                                    </div>

                                                    {{-- Ordered Items (with scroll) --}}
                                                    @if ($payment->order && $payment->order->orderItems->count())
                                                        <div class="mb-4">
                                                            <h6 class="text-muted mb-3">Ordered Items</h6>

                                                            <!-- Scrollable Container -->
                                                            <div style="max-height: 300px; overflow-y: auto;">
                                                                @foreach ($payment->order->orderItems as $index => $item)
                                                                    <div class="border rounded p-3 mb-3 bg-light">
                                                                        <p><strong>Product Name:</strong>
                                                                            {{ $item->product->product_name ?? '--' }}</p>
                                                                        <p><strong>Quantity:</strong>
                                                                            {{ $item->qty ?? '--' }}</p>
                                                                        <p><strong>Price:</strong>
                                                                            ${{ number_format($item->sale_price ?? 0, 2) }}
                                                                        </p>

                                                                        @if ($payment->by_admin == 1)
                                                                        @else
                                                                            @if ($item->product)
                                                                                <p><strong>Shipping Cost:</strong>
                                                                                    ${{ number_format($item->product->shipping_cost * $item->qty, 2) }}
                                                                                </p>
                                                                            @else
                                                                                Not Found
                                                                            @endif
                                                                        @endif
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endif

                                                    {{-- Payment Info --}}
                                                    <div>
                                                        {{-- <h6 class="text-muted mb-2">Payment Info</h6> --}}

                                                        <div class="info-section">
                                                            <div class="section-title text-success">💳 Transaction Details
                                                            </div>
                                                            <div class="card-body p-0">
                                                                <ul class="list-group list-group-flush">

                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between">
                                                                        <strong>Payment Method:</strong>
                                                                        <span
                                                                            class="badge bg-secondary">{{ ucfirst($payment->payment_gateway ?? ' ') }}</span>
                                                                    </li>
                                                                    @if ($payment->payment_gateway === 'cash')
                                                                        <li
                                                                            class="list-group-item d-flex justify-content-between">
                                                                            <strong>Cash Amount:</strong>
                                                                            <span>${{ number_format($payment->cash_amount, 2) }}</span>
                                                                        </li>
                                                                    @endif
                                                                    @if ($payment->payment_gateway === 'paypal')
                                                                        <li
                                                                            class="list-group-item d-flex justify-content-between">
                                                                            <strong>Transaction ID:</strong>
                                                                            <span>{{$payment->transaction_id }}</span>
                                                                        </li>
                                                                    @endif
                                                                    @if ($payment->payment_gateway === 'card')
                                                                        <li
                                                                            class="list-group-item d-flex justify-content-between">
                                                                            <strong>Card Number:</strong>
                                                                            <span>{{ $payment->card_number ?? '--' }}</span>
                                                                        </li>
                                                                        <li
                                                                            class="list-group-item d-flex justify-content-between">
                                                                            <strong>Card Amount ($):</strong>
                                                                            <span>${{ number_format($payment->card_amount, 2) }}</span>
                                                                        </li>
                                                                    @endif

                                                                    
                                                                    @if ($payment->payment_gateway === 'check')
                                                                        <li
                                                                            class="list-group-item d-flex justify-content-between">
                                                                            <strong>Check Number:</strong>
                                                                            <span>{{ $payment->check_number ?? '--' }}</span>
                                                                        </li>
                                                                        <li
                                                                            class="list-group-item d-flex justify-content-between">
                                                                            <strong>Check Amount ($):</strong>
                                                                            <span>${{ number_format($payment->check_amount, 2) }}</span>
                                                                        </li>
                                                                        <li
                                                                            class="list-group-item d-flex justify-content-between">
                                                                            <strong>Check Date:</strong>
                                                                            <span>{{ \Carbon\Carbon::parse($payment->check_date)->format('F d, Y') }}</span>
                                                                        </li>
                                                                    @endif

                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between">
                                                                        <strong>Toward Membership ($):</strong>
                                                                        <span>${{ number_format($payment->toward_membership, 2) }}</span>
                                                                    </li>
                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between">
                                                                        <strong>Toward Event ($):</strong>
                                                                        <span>${{ number_format($payment->toward_event, 2) }}</span>
                                                                    </li>
                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between">
                                                                        <strong>Toward Donation ($):</strong>
                                                                        <span>${{ number_format($payment->toward_donation, 2) }}</span>
                                                                    </li>
                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between">
                                                                        <strong>Miscellaneous ($):</strong>
                                                                        <span>${{ number_format($payment->miscellaneous, 2) }}</span>
                                                                    </li>

                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between">
                                                                        <strong>Paid On:</strong>
                                                                        <span>{{ \Carbon\Carbon::parse($payment->paid_at)->format('F d, Y') }}</span>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        @if ($payment->by_admin == 1)
                                                        @else
                                                            @if ($payment->order)
                                                                <p><strong>Total Shipping Cost:</strong> <span
                                                                        class="fw-bold text-dark">${{ number_format($payment->order->shipping_cost, 2) }}</span>
                                                                </p>
                                                            @else
                                                                Not Found
                                                            @endif
                                                        @endif
                                                        <p><strong>Total Amount For Store ($):</strong> <span
                                                                class="fw-bold text-dark">${{ number_format($payment->total_payment, 2) }}</span>
                                                        </p>

                                                        <h6 class="text-muted mb-2">Other Info</h6>
                                                        <p><strong>Notes:</strong> <span
                                                                class="fw-bold text-dark">{{ $payment->admin_notes }}</span>
                                                        </p>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="modal fade" id="orderDetailEditModal{{ $payment->order_id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">

                                                <div class="modal-header text-white" style="background-color: #00315C">
                                                    <h4 class="modal-title" style="color: #fff">
                                                        Edit Transaction Details
                                                    </h4>
                                                    <button type="button" class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal"></button>
                                                </div>

                                                <form action="{{ route('admin.getOrderPaymentUpdate') }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="id" value="{{ $payment->id }}">
                                                    <div class="modal-body">
                                                        <div class="info-section">
                                                            <div class="section-title text-success mb-3">💳</div>

                                                            <ul class="list-group list-group-flush">
                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Payment Method:</strong>
                                                                    <select name="payment_gateway"
                                                                        class="form-select w-50">
                                                                        <option value="paypal"
                                                                            {{ $payment->payment_gateway == 'paypal' ? 'selected' : '' }}>
                                                                            PayPal</option>
                                                                        <option value="card"
                                                                            {{ $payment->payment_gateway == 'card' ? 'selected' : '' }}>
                                                                            Card</option>
                                                                        <option value="cash"
                                                                            {{ $payment->payment_gateway == 'cash' ? 'selected' : '' }}>
                                                                            Cash</option>
                                                                        <option value="check"
                                                                            {{ $payment->payment_gateway == 'check' ? 'selected' : '' }}>
                                                                            Check</option>
                                                                    </select>
                                                                </li>
                                                                @if ($payment->payment_gateway === 'paypal')
                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between align-items-center">
                                                                        <strong>Transaction ID:</strong>
                                                                        <input type="text" name="transaction_id"
                                                                            value="{{ $payment->transaction_id }}"
                                                                            class="form-control w-50">
                                                                    </li>
                                                                @endif
                                                                @if ($payment->payment_gateway === 'card')
                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between align-items-center">
                                                                        <strong>Card Number:</strong>
                                                                        <input type="text" name="card_number"
                                                                            value="{{ $payment->card_number }}"
                                                                            class="form-control w-50">
                                                                    </li>

                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between align-items-center">
                                                                        <strong>Card Amount ($):</strong>
                                                                        <input type="number" min="0.00"
                                                                            step="0.01" name="card_amount"
                                                                            value="{{ $payment->card_amount }}"
                                                                            class="form-control w-50">
                                                                    </li>
                                                                @endif
                                                                @if ($payment->payment_gateway === 'cash' || $payment->payment_gateway === 'offline')
                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between align-items-center">
                                                                        <strong>Cash Amount ($):</strong>
                                                                        <input type="number" min="0.00"
                                                                            step="0.01" name="cash_amount"
                                                                            value="{{ $payment->cash_amount }}"
                                                                            class="form-control w-50">
                                                                    </li>
                                                                @endif
                                                                @if ($payment->payment_gateway === 'check')
                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between align-items-center">
                                                                        <strong>Check Number:</strong>
                                                                        <input type="text" name="check_number"
                                                                            value="{{ $payment->check_number }}"
                                                                            class="form-control w-50">
                                                                    </li>

                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between align-items-center">
                                                                        <strong>Check Amount ($):</strong>
                                                                        <input type="number" min="0.00"
                                                                            step="0.01" name="check_amount"
                                                                            value="{{ $payment->check_amount }}"
                                                                            class="form-control w-50">
                                                                    </li>

                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between align-items-center">
                                                                        <strong>Check Date:</strong>
                                                                        <input type="text" id="check_date"
                                                                            name="check_date"
                                                                            value="{{ $payment->check_date ? \Carbon\Carbon::parse($payment->check_date)->format('m-d-Y') : '' }}"
                                                                            class="form-control w-50" autocomplete="off">
                                                                    </li>
                                                                @endif
                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Total Amount For Store ($):</strong>
                                                                    <input type="number" min="0.00" step="0.01"
                                                                        name="amount"
                                                                        value="{{ number_format($payment->total_payment, 2) }}"
                                                                        class="form-control w-50">
                                                                </li>

                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Toward Donation ($):</strong>
                                                                    <input type="number" min="0.00" step="0.01"
                                                                        name="toward_donation"
                                                                        value="{{ number_format($payment->toward_donation, 2) }}"
                                                                        class="form-control w-50">
                                                                </li>

                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Toward Event ($):</strong>
                                                                    <input type="number" min="0.00" step="0.01"
                                                                        name="toward_event"
                                                                        value="{{ number_format($payment->toward_event , 2) }}"
                                                                        class="form-control w-50">
                                                                </li>

                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Toward Membership ($):</strong>
                                                                    <input type="number" min="0.00" step="0.01"
                                                                        name="toward_membership"
                                                                        value="{{ $payment->toward_membership }}"
                                                                        class="form-control w-50">
                                                                </li>

                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Miscellaneous ($):</strong>
                                                                    <input type="number" min="0.00" step="0.01"
                                                                        name="miscellaneous"
                                                                        value="{{ $payment->miscellaneous }}"
                                                                        class="form-control w-50">
                                                                </li>

                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Status:</strong>
                                                                    <select name="payment_status"
                                                                        class="form-select w-50">
                                                                        <option value="completed"
                                                                            {{ $payment->payment_status == 'completed' ? 'selected' : '' }}>
                                                                            Completed</option>
                                                                        <option value="updated"
                                                                            {{ $payment->payment_status == 'updated' ? 'selected' : '' }}>
                                                                            Updated</option>
                                                                        <option value="pending"
                                                                            {{ $payment->payment_status == 'pending' ? 'selected' : '' }}>
                                                                            Pending</option>
                                                                    </select>
                                                                </li>

                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Paid On:</strong>
                                                                    <input type="text" id="paid_at_date"
                                                                        name="paid_at"
                                                                        value="{{ \Carbon\Carbon::parse($payment->paid_at)->format('m-d-Y') }}"
                                                                        class="form-control w-50">
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer justify-content-between">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Update</button>
                                                    </div>
                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                        <hr>


<div class="d-flex justify-content-between mt-2">
                            <div>
                                Showing {{ $payments->firstItem() }} to {{ $payments->lastItem() }} of
                                {{ $payments->total() }} entries
                            </div>
                            <div>
                                {{ $payments->links() }}
                            </div>
                        </div>


                    </div>
                </div>

            </div>
        </div>
    </div>
    @include('admin.payment_history.saleProductModal')
    <script>
        $(document).ready(function() {
            function toggleUserFields() {
                const selected = $('input[name="user_type"]:checked').val();

                if (selected === 'existing') {
                    $('#existingUserSection').show();
                    $('#old_user').show();
                    $('#new_user').hide();
                    // $('#newUserFields').hide();

                    $('#old_user').show().find('[name="postal_code"]').attr('required', true);
                    $('#new_user').hide().find('[name="postal_code"]').removeAttr('required');
                } else {
                    $('#existingUserSection').hide();
                    $('#old_user').hide();
                    $('#new_user').show();
                    // $('#newUserFields').show();
                    $('#new_user').show().find('[name="postal_code"]').attr('required', true);
                    $('#old_user').hide().find('[name="postal_code"]').removeAttr('required');
                    // clear existing user select
                    $('#userSelect').val('');
                }
            }

            // on page load
            toggleUserFields();

            // on radio change
            $('.userTypeToggle').on('change', function() {
                toggleUserFields();
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#userSelect').select2({
                placeholder: 'Search for a user...',
                ajax: {
                    url: '{{ route('admin.users.search') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term // search query
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                },
                theme: 'bootstrap-5', // Optional if you're using Bootstrap 5
                minimumInputLength: 2,
                dropdownParent: $('#saleProductModal')
            });
        });

        $(document).ready(function() {
            let rowIndex = 0;

            // Add product row
            $('#addProductBtn').on('click', function() {
                rowIndex++;
                let newRow = $('#productRowTemplate').clone().removeClass('d-none');
                newRow.find(".priceInput").attr("required", true);
                newRow.find(".qtyField").attr("required", true);
                newRow.find("input, select").prop("disabled", false);
                // Give unique IDs for select2
                let select = newRow.find('.productSelect');
                select.attr('id', 'productSelect_' + rowIndex);

                $('#productContainer').append(newRow);

                // Initialize select2 for this row
                select.select2({
                    placeholder: 'Search for a product...',
                    ajax: {
                        url: '{{ route('admin.ajax.products') }}',
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                q: params.term,
                                page: params.page || 1
                            };
                        },
                        processResults: function(data, params) {
                            params.page = params.page || 1;
                            return {
                                results: data,
                                pagination: {
                                    more: data.current_page < data.last_page
                                }
                            };
                        },
                        cache: true
                    },
                    theme: 'bootstrap-5',
                    minimumInputLength: 2,
                    dropdownParent: $('#saleProductModal .modal-content')
                });
            });

            // Handle product change for dynamic rows
            $(document).on('change', '.productSelect', function() {
                let row = $(this).closest('.product-row');
                let productId = $(this).val();

                if (productId) {
                    $.ajax({
                        url: '/admin/products/' + productId + '/details',
                        method: 'GET',
                        data: {
                            user_id: selectedUserId
                        },
                        success: function(response) {
                            if (response.quantity === 0 || response.quantity === null) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Product not available',
                                    text: 'Because quantity is 0',
                                    confirmButtonText: 'OK'
                                });

                                // Clear fields
                                row.find('.priceInput').val('');
                                row.find('.quantityInput').val('');
                                row.find('.unitPrice').val('');
                                row.find('.qtyField').val('');

                                updateTotalAmount();
                                return; // stop further execution
                            }
                            if (response.price && response.quantity) {
                                row.find('.priceInput').val(response.price);
                                row.find('.quantityInput').val(response.quantity);

                                row.find('.unitPrice').val(response.price);
                                row.find('.qtyField').val(1);
                                updateTotalAmount()
                            }
                        },
                        error: function() {
                            alert('Product not found.');
                        }
                    });
                } else {
                    row.find('.priceInput').val('');
                    row.find('.quantityInput').val('');
                    row.find('.unitPrice').val('');
                    updateTotalAmount();
                }
            });

            $(document).on('input', '.qtyField', function() {
                let row = $(this).closest('.product-row');
                let qty = parseInt($(this).val()) || 0;
                let unitPrice = parseFloat(row.find('.unitPrice').val()) || 0;

                let total = qty * unitPrice;
                row.find('.priceInput').val(total);
                updateTotalAmount();
            });

            // Remove row
            $(document).on('click', '.removeProduct', function() {
                $(this).closest('.product-row').remove();
                updateTotalAmount();
            });
        });
    </script>

    <script>
        let selectedUserId = null;
        $(document).ready(function() {
            $('.getUserDetails').on('change', function() {
                const userId = $(this).val();
                selectedUserId = userId;
                $.ajax({
                    url: "/admin/users/" + userId + "/details",
                    type: "GET",
                    dataType: "json",
                    success: function(user) {
                        $('input[name="first_name"]').val(user.first_name);
                        $('input[name="last_name"]').val(user.last_name);
                        $('input[name="email"]').val(user.email);
                        $('input[name="username"]').val(user.username);
                        $('input[name="phone"]').val(user.mobile_number);
                        $('input[name="organization"]').val(user.company);
                        $('input[name="city"]').val(user.city);
                        $('input[name="state"]').val(user.state);
                        $('input[name="country"]').val(user.country);
                        $('input[name="postal_code"]').val(user.postal_code);
                        $('textarea[name="address1"]').val(user.address);
                    },
                    error: function() {
                        Swal.fire('Error', 'Failed to fetch user details.', 'error');
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            let isSelect2Initialized = false;
            $('#saleProductModal').on('shown.bs.modal', function() {
                if (!isSelect2Initialized) {
                    $('#productSelect').select2({
                        placeholder: 'Search for a product...',
                        ajax: {
                            url: '{{ route('admin.ajax.products') }}',
                            dataType: 'json',

                            delay: 250,
                            data: function(params) {
                                return {
                                    q: params.term, // Search term entered by the user
                                    page: params.page || 1 // Get current page number
                                };
                            },
                            processResults: function(data, params) {
                                params.page = params.page || 1
                                return {
                                    results: data,
                                    pagination: {
                                        more: data.current_page < data
                                            .last_page // Check if there's another page
                                    }
                                };
                            },
                            cache: true
                        },
                        theme: 'bootstrap-5', // Optional if you're using Bootstrap 5
                        minimumInputLength: 2,
                        dropdownParent: $('#saleProductModal .modal-content')
                    });
                    isSelect2Initialized = true;
                }
            });
        });
    </script>


    <script>
        $(document).ready(function() {

            // Form submit event
            $('#saleProductForm').on('submit', function(e) {
                e.preventDefault(); // default submit stop

                let formData = $(this).serialize(); // sab fields ko serialize karega
                $('#submitBtn').attr('disabled', true);
                $('#updateLoader').removeClass('d-none');
                $('#updateBtnText').text('Saving....');
                $.ajax({
                    url: "{{ route('admin.product.manual_sale') }}", // apna route name yaha dijiye
                    method: "POST",
                    data: formData,
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: '✅ Success!',
                                text: response.message,
                                showConfirmButton: false,
                                timer: 3000 // 3 sec me auto close
                            });

                            setTimeout(function() {
                                location.reload(); // page refresh
                            }, 3000);

                        } else {
                            Swal.fire({
                                icon: 'warning',
                                title: '⚠️ Warning!',
                                text: response.message,
                                showConfirmButton: true
                            });

                            $('#submitBtn').attr('disabled', false);
                            $('#updateBtnText').text('Submit');
                            $('#updateLoader').addClass('d-none');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            let msg = "";
                            $.each(errors, function(key, value) {
                                msg += value[0] + "\n";
                            });

                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: msg,
                                showConfirmButton: true
                            });

                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: '❌ Error!',
                                text: 'Something went wrong, please try again!',
                                showConfirmButton: true
                            });
                        }

                        $('#submitBtn').attr('disabled', false);
                        $('#updateBtnText').text('Submit');
                        $('#updateLoader').addClass('d-none');
                    }
                });
            });

        });
    </script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script>
        $('#payment_gateway').on('change', function() {
            let gateway = $(this).val();
            $('.payment-field').addClass('d-none'); // hide all

            if (gateway === 'card') {
                $('#card_number_field').removeClass('d-none');
                $('#card_amount_field').removeClass('d-none');
            } else if (gateway === 'check') {
                $('#check_number_field').removeClass('d-none');
                $('#check_date_field').removeClass('d-none');
                $('#check_amount_field').removeClass('d-none');
                $('#cash_amount_field').addClass('d-none');
            } else if (gateway === 'cash') {
                // cash selected -> no extra field
                $('#cash_amount_field').removeClass('d-none');
            } else {
                $('#transaction_id_field').removeClass('d-none');
            }
        });
        $('#paid_at').datepicker({
            format: "mm-dd-yyyy",
            autoclose: true,
            todayHighlight: true
        });

        $('#check_date').datepicker({
            format: "mm-dd-yyyy",
            autoclose: true,
            todayHighlight: true
        });

        $('#paid_at_date').datepicker({
            format: "mm-dd-yyyy",
            autoclose: true,
            todayHighlight: true
        });


         $('#from_date').datepicker({
            format: "mm-dd-yyyy",
            autoclose: true,
            todayHighlight: true
        });

        $('#to_date').datepicker({
            format: "mm-dd-yyyy",
            autoclose: true,
            todayHighlight: true
        });
        
    </script>
    <script>
        function updateTotalAmount() {
            let total = 0;
            $('.priceInput').each(function() {
                let val = parseFloat($(this).val()) || 0;
                total += val;
            });
            $('input[name="total_amount"]').val(total);
        }
    </script>

    <script>
        const defaultCountry = "United States";
        const defaultState = "Missouri";
        const defaultCity = "Saint Charles";

        const countrySelect = document.getElementById("country");
        const stateSelect = document.getElementById("state");
        const citySelect = document.getElementById("city");

        // Helper function to fetch JSON from backend proxy
        async function fetchJSON(url) {
            const res = await fetch(url);
            return await res.json();
        }

        // 1️⃣ Load countries
        async function loadCountries() {
            const data = await fetchJSON('/api/countries'); // backend proxy
            data.geonames.forEach(country => {
                const option = new Option(country.countryName, country.countryName);
                countrySelect.add(option);
            });

            // Default country
            countrySelect.value = defaultCountry;
            loadStates(defaultCountry);
        }

        // 2️⃣ Load states for selected country
        async function loadStates(countryName) {
            stateSelect.innerHTML = "<option value=''>Select State</option>";
            citySelect.innerHTML = "<option value=''>Select City</option>";

            if (!countryName) return;

            const countriesData = await fetchJSON('/api/countries');
            const countryObj = countriesData.geonames.find(c => c.countryName === countryName);
            if (!countryObj) return;

            const statesData = await fetchJSON(`/api/states/${countryObj.geonameId}`);
            statesData.geonames.forEach(state => {
                const option = new Option(state.name, state.name);
                stateSelect.add(option);
            });

            // Default state
            stateSelect.value = defaultState;
            loadCities(defaultState);
        }

        // 3️⃣ Load cities for selected state
        async function loadCities(stateName) {
            citySelect.innerHTML = "<option value=''>Select City</option>";
            if (!stateName) return;

            const countryName = countrySelect.value;
            const countriesData = await fetchJSON('/api/countries');
            const countryObj = countriesData.geonames.find(c => c.countryName === countryName);
            if (!countryObj) return;

            const statesData = await fetchJSON(`/api/states/${countryObj.geonameId}`);
            const stateObj = statesData.geonames.find(s => s.name === stateName);
            if (!stateObj) return;

            const citiesData = await fetchJSON(`/api/cities/${stateObj.geonameId}`);
            citiesData.geonames.forEach(city => {
                // const option = new Option(city.name, city.name);
                const option = new Option(city.toponymName, city.toponymName);
                citySelect.add(option);
            });

            // Default city
            citySelect.value = defaultCity;
        }

        // Event listeners
        countrySelect.addEventListener('change', () => loadStates(countrySelect.value));
        stateSelect.addEventListener('change', () => loadCities(stateSelect.value));

        // Initial load
        loadCountries();
    </script>

    <script>
        document.getElementById("phone").addEventListener("input", function(e) {
            let x = e.target.value.replace(/\D/g, "").substring(0, 10); // sirf 10 digit
            let formatted = "";

            if (x.length > 6) {
                formatted = `(${x.substring(0,3)}) ${x.substring(3,6)}-${x.substring(6,10)}`;
            } else if (x.length > 3) {
                formatted = `(${x.substring(0,3)}) ${x.substring(3,6)}`;
            } else if (x.length > 0) {
                formatted = `(${x.substring(0,3)}`;
            }

            e.target.value = formatted;
        });
    </script>
    <script>
        document.querySelector('input[name="postal_code"]').addEventListener('input', function(e) {
            let value = e.target.value;

            // sirf digits aur ek hyphen allow
            value = value.replace(/[^0-9\-]/g, '');

            // agar ek se jyada hyphen ho gaya to remove karo
            let parts = value.split('-');
            if (parts.length > 2) {
                value = parts[0] + '-' + parts[1];
            }

            // 5 digit ke baad hi hyphen allow hoga
            if (parts[0].length > 5) {
                parts[0] = parts[0].substring(0, 5);
            }

            // hyphen ke baad max 4 digit
            if (parts[1] && parts[1].length > 4) {
                parts[1] = parts[1].substring(0, 4);
            }

            // final join
            value = parts.join('-');
            e.target.value = value;
        });
    </script>
   

<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('productSearch');
    const dropdown = document.getElementById('productDropdown');
    const hiddenInput = document.getElementById('productId');
    const form = document.getElementById('productFilterForm');

    // Show dropdown on focus
    input.addEventListener('focus', () => {
        dropdown.style.display = 'block';
    });

    // Filter options on keyup
    input.addEventListener('keyup', () => {
        const filter = input.value.toLowerCase();
        const items = dropdown.querySelectorAll('.dropdown-item');
        items.forEach(item => {
            if (item.textContent.toLowerCase().includes(filter)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // Click on option
    dropdown.querySelectorAll('.dropdown-item').forEach(item => {
        item.addEventListener('click', () => {
            input.value = item.textContent;
            hiddenInput.value = item.dataset.value;
            dropdown.style.display = 'none';
            form.submit(); // auto-submit on select
        });
    });

    // Click outside to close
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown-container')) {
            dropdown.style.display = 'none';
        }
    });

    // Optional: clear hidden input if user deletes text
    input.addEventListener('input', () => {
        if (input.value === '') hiddenInput.value = '';
    });
});
</script>
@endsection
