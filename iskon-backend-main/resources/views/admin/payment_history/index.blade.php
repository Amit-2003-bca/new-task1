@extends('admin.layouts.app')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .btn-launch {
            margin-top: 50px;
            background: linear-gradient(to right, #ff512f, #dd2476);
            border: none;
            color: white;
            padding: 15px 30px;
            font-size: 18px;
            border-radius: 50px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            transition: 0.3s;
        }

        .btn-launch:hover {
            transform: scale(1.05);
            background: linear-gradient(to right, #dd2476, #ff512f);
        }

        .modal-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            border: none;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            background: linear-gradient(to right, #00315C, #00315C);
            color: white;
            border-bottom: none;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }

        .info-section {
            margin-bottom: 30px;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            background: white;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            border-bottom: 2px solid #eee;
            margin-bottom: 15px;
            padding-bottom: 5px;
            color: #333;
        }

        .modal-footer {
            border-top: none;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            background: #fff;
        }



        @media (max-width: 576px) {
            .modal-body {
                padding: 20px;
            }
        }

        .flatpickr-calendar {
            z-index: 1055 !important;
            /* Bootstrap modal z-index > 1050 */
        }

        .flatpickr-months .flatpickr-prev-month,
        .flatpickr-months .flatpickr-next-month {
            width: 1.5rem;
            height: 1.5rem;
        }

        .flatpickr-months .flatpickr-monthDropdown-month,
        .flatpickr-months .numInputWrapper input {
            width: 5rem;
            text-align: center;
        }

        .modal-dialog {
            overflow: visible;
        }

        .modal-body {
            position: relative;
            /* modal ke andar popup ke liye reference */
        }

        .flatpickr-calendar {
            z-index: 1055 !important;
            /* modal ke upar dikhe */
        }
    </style>
    <div class="d-flex flex-column flex-column-fluid">

        <div class="custom-app-toolbar">
            <div class="left">
                <p>Membership Payment History</p>
                <ul>
                    <li>
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                    </li>
                    {{-- <li>
                        <a href="#">Subscription</a>
                    </li> --}}
                </ul>
            </div>
            <div class="right">
                {{-- @can('staff-create')
                    <a href="{{ route('admin.subscription.create') }}" class="btn btn-primary">
                        Create Staff
                    </a>
                @endcan --}}
            </div>
            <div class="right">
                <a href="{{ route('admin.exportPaymentHistory', request()->query()) }}"
                    class="btn btn-success text-align-end mt-2">
                    Export CSV
                </a>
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

                        <form action="{{ route('admin.getPayment') }}" method="GET" class="row g-2 mb-3 mt-4">
                            <div class="col-md-3">
                                <input type="text" name="search" class="form-control" placeholder="Search by name..."
                                    value="{{ request('search') }}">
                            </div>

                            <div class="col-md-3">
                                <select name="membership_plan_id" class="form-control" onchange="this.form.submit()">
                                    <option value="">-- All Plans --</option>
                                    @foreach ($membershipPlans as $plan)
                                        <option value="{{ $plan->id }}"
                                            {{ request('membership_plan_id') == $plan->id ? 'selected' : '' }}>
                                            {{ $plan->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <select name="per_page" class="form-control" onchange="this.form.submit()">
                                    <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <button type="submit" class="btn btn-success">Search</button>
                                <a href="{{ route('admin.getPayment') }}" class="btn  btn-primary">Reset</a>
                            </div>
                        </form>


                        <table id="" class="table table-hover table-bordered table-striped align-middle gy-5">

                            <thead style="background-color:#00315C; color: white;">
                                <tr>
                                    {{-- <th>No.</th> --}}
                                    <th>User Name</th>
                                    <th>Membership Plan</th>
                                    <th>Total Payment</th>
                                    <th>Transaction</th>
                                    <th>Address</th>
                                    <th>Payment Date</th>
                                    {{-- <th>Currency</th> --}}
                                    <th>Status</th>
                                    <th>Last Update By</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody class="fw-semibold text-gray-600">
                                @foreach ($payments as $index => $payment)
                                    <tr>
                                        {{-- <td>{{ $index + 1 }}</td> --}}
                                        <td>
                                            @if ($payment->user)
                                                {{ $payment->user->prefix . ' ' . $payment->user->first_name . ' ' . $payment->user->last_name }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        @if ($payment->payment_gateway == 'comp')
                                            <td>{{ $payment->plan->name . ' - Comp' ?? ' ' }}</td>
                                        @else
                                            <td>{{ $payment->plan->name ?? ' ' }}</td>
                                        @endif
                                        <td>${{ number_format($payment->total_payment, 2) }}</td>
                                        <td>
                                            @if ($payment->payment_gateway === 'check')
                                                {{ 'Check' }}
                                            @elseif($payment->payment_gateway === 'card')
                                                {{ 'Card' }}
                                            @elseif($payment->payment_gateway === 'cash')
                                                {{ 'Cash' }}
                                            @elseif($payment->payment_gateway === 'comp')
                                                {{ 'Comp' }}
                                            @else
                                                {{ 'Paypal' }}
                                            @endif
                                        </td>
                                        <td>
                                            @if ($payment->user)
                                                {{ $payment->user->address . ',' . $payment->user->city . ',' . $payment->user->state }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($payment->paid_at)->format('m/d/Y') }}</td>
                                        {{-- <td>{{ $payment->currency ?? 'N/A' }}</td> --}}
                                        <td>{{ $payment->status ?? '' }}</td>
                                        <td>{{ $payment->last_update ?? '' }}</td>
                                        <td>

                                            <button type="button" class="btn btn-sm" style="background-color: #00315C; "
                                                data-bs-toggle="modal"
                                                data-bs-target="#paymentHistoryModal{{ $payment->id }}">
                                                <i class="fa fa-eye" style="color:#ffff"></i>
                                            </button>

                                            <button type="button" class="btn btn-sm mt-1"
                                                style="background-color: #1ae94e; " data-bs-toggle="modal"
                                                data-bs-target="#paymentHistoryEditModal{{ $payment->id }}">
                                                <i class="fa fa-edit" style="color:#ffff"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="paymentHistoryModal{{ $payment->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">

                                                <div class="modal-header  text-white" style="background-color: #00315C">
                                                    <h4 class="modal-title" style="color: #fff">
                                                        User Details: {{ $payment->user->first_name ?? '' }}
                                                        {{ $payment->user->last_name ?? '' }} (
                                                        {{ $payment->member_user->membership_number ?? '' }} )
                                                    </h4>
                                                    <button type="button" class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">

                                                    <!-- Personal Info -->
                                                    <div class="info-section">
                                                        <div class="section-title text-primary">👤 Personal Information
                                                        </div>
                                                        <p><strong>Full Name:</strong>
                                                            {{ $payment->user->first_name ?? '' }}
                                                            {{ $payment->user->last_name ?? '' }}</p>
                                                        <p><strong>Email:</strong> {{ $payment->user->email ?? ' ' }}</p>
                                                        <p><strong>Phone:</strong>
                                                            {{ $payment->user->mobile_number ?? ' ' }}</p>
                                                        @if ($payment->payment_gateway === 'comp')
                                                            <p><strong>Plan Name:</strong>
                                                                {{ $payment->plan->name . ' - Comp' ?? ' ' }}</p>
                                                        @else
                                                            <p><strong>Plan Name:</strong>
                                                                {{ $payment->plan->name ?? ' ' }}</p>
                                                        @endif
                                                        <p><strong>Membership Number:</strong>
                                                            {{ $payment->member_user->membership_number ?? ' ' }}</p>
                                                    </div>

                                                    <!-- Transaction Info -->
                                                    <div class="info-section">
                                                        <div class="section-title text-success">💳 Transaction Details</div>
                                                        {{-- @if (!$payment->payment_gateway === 'paypal')
                        <p><strong>Membership price ($):</strong> ${{ number_format($payment->total_payment, 2) }}</p>
                        @endif --}}

                                                        {{--  --}}
                                                        <ul class="list-group list-group-flush">

                                                            <li class="list-group-item d-flex justify-content-between">
                                                                <strong>Payment Method:</strong> <span
                                                                    class="badge bg-secondary">{{ ucfirst($payment->payment_gateway ?? ' ') }}</span>
                                                            </li>

                                                            @if ($payment->payment_gateway === 'paypal')
                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Transaction ID:</strong>
                                                                    {{ $payment->transaction_id ?? ' ' }}
                                                                </li>
                                                            @endif

                                                            @if ($payment->payment_gateway === 'card')
                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Card Number:</strong>
                                                                    {{ $payment->card_number ?? ' ' }}
                                                                </li>
                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Card Amount ($):</strong>
                                                                    ${{ number_format($payment->card_amount, 2) }}
                                                                </li>
                                                            @endif

                                                            @if ($payment->payment_gateway === 'cash')
                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Cash Amount:</strong>
                                                                    ${{ number_format($payment->cash_amount, 2) }}
                                                                </li>
                                                            @endif

                                                            @if ($payment->payment_gateway === 'check')
                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Check Number:</strong>
                                                                    {{ $payment->check_number ?? ' ' }}
                                                                </li>
                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Check Amount ($):</strong>
                                                                    ${{ number_format($payment->check_amount, 2) }}
                                                                </li>
                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Check Date:</strong>
                                                                    {{ \Carbon\Carbon::parse($payment->check_date)->format('F d, Y') }}
                                                                </li>
                                                            @endif

                                                            <li class="list-group-item d-flex justify-content-between">
                                                                <strong>Membership Price ($):</strong>
                                                                ${{ number_format($payment->total_payment, 2) }}
                                                            </li>
                                                            <li class="list-group-item d-flex justify-content-between">
                                                                <strong>Toward Donation ($):</strong>
                                                                ${{ number_format($payment->toward_donation, 2) }}
                                                            </li>
                                                            <li class="list-group-item d-flex justify-content-between">
                                                                <strong>Toward Event ($):</strong>
                                                                ${{ number_format($payment->toward_event, 2) }}
                                                            </li>
                                                            <li class="list-group-item d-flex justify-content-between">
                                                                <strong>Toward Store ($):</strong>
                                                                ${{ number_format($payment->toward_store, 2) }}
                                                            </li>
                                                            <li class="list-group-item d-flex justify-content-between">
                                                                <strong>Miscellaneous ($):</strong>
                                                                ${{ number_format($payment->miscellaneous, 2) }}
                                                            </li>

                                                            <li class="list-group-item d-flex justify-content-between">
                                                                <strong>Status:</strong>
                                                                @if ($payment->payment_status == 'completed')
                                                                    <span
                                                                        class="badge bg-success text-white">Fulfilled</span>
                                                                @elseif($payment->payment_status == 'updated')
                                                                    <span class="badge bg-warning text-dark">Updated</span>
                                                                @else
                                                                    <span
                                                                        class="badge bg-secondary">{{ ucfirst($payment->status ?? ' ') }}</span>
                                                                @endif
                                                            </li>

                                                            <li class="list-group-item d-flex justify-content-between">
                                                                <strong>Paid On:</strong>
                                                                {{ \Carbon\Carbon::parse($payment->paid_at)->format('F d, Y') }}
                                                            </li>

                                                        </ul>
                                                    </div>

                                                    <!-- Address Info -->
                                                    <div class="info-section">
                                                        <div class="section-title text-info">🏠 Address Details</div>
                                                        <p><strong>Address:</strong> {{ $payment->user->address1 ?? ' ' }}
                                                            {{ $payment->user->address2 ?? ' ' }}</p>
                                                        <p><strong>City:</strong> {{ $payment->user->city ?? ' ' }}</p>
                                                        <p><strong>State:</strong> {{ $payment->user->state ?? ' ' }}</p>
                                                        <p><strong>Postal Code:</strong>
                                                            {{ $payment->user->postal_code ?? ' ' }}</p>
                                                        <p><strong>Country:</strong> {{ $payment->user->country ?? ' ' }}
                                                        </p>
                                                    </div>

                                                    <!-- Other Info -->
                                                    <div class="info-section">
                                                        <div class="section-title text-primary">📝 Additional Information
                                                        </div>
                                                        <p><strong>Notes:</strong> {{ $payment->notes ?? ' ' }}</p>
                                                        {{-- <p><strong>Confmirmation Code:</strong> {{ $payment->confirmation_code ?? ' ' }}</p> --}}
                                                    </div>

                                                </div>

                                                <div class="modal-footer justify-content-between">

                                                    <div>
                                                        {{-- <button class="btn btn-outline-primary" onclick="printDonation({{ $payment->id }})">
            <i class="bi bi-printer"></i> Print
          </button> --}}
                                                        <button class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>



                                    <div class="modal fade" id="paymentHistoryEditModal{{ $payment->id }}"
                                        tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">

                                                <div class="modal-header text-white" style="background-color: #00315C">
                                                    <h4 class="modal-title" style="color: #fff">
                                                        User Details: {{ $payment->user->first_name ?? '' }}
                                                        {{ $payment->user->last_name ?? '' }}
                                                        ({{ $payment->member_user->membership_number ?? '' }})
                                                    </h4>
                                                    <button type="button" class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal"></button>
                                                </div>

                                                <form action="{{ route('admin.getPayment.update') }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="id" value="{{ $payment->id }}">
                                                    <div class="modal-body">
                                                        <div class="info-section">
                                                            <div class="section-title text-success mb-3">💳Edit Transaction
                                                                Details</div>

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
                                                                        <input type="text" name="paypal_capture_id"
                                                                            value="{{ $payment->paypal_capture_id }}"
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
                                                                    <strong>Membership Price ($):</strong>
                                                                    <input type="number" min="0.00" step="0.01"
                                                                        name="amount"
                                                                        value="{{ $payment->total_payment }}"
                                                                        class="form-control w-50">
                                                                </li>

                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Toward Donation ($):</strong>
                                                                    <input type="number" min="0.00" step="0.01"
                                                                        name="toward_donation"
                                                                        value="{{ $payment->toward_donation }}"
                                                                        class="form-control w-50">
                                                                </li>

                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Toward Event ($):</strong>
                                                                    <input type="number" min="0.00" step="0.01"
                                                                        name="toward_event"
                                                                        value="{{ $payment->toward_event }}"
                                                                        class="form-control w-50">
                                                                </li>

                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Toward Store ($):</strong>
                                                                    <input type="number" min="0.00" step="0.01"
                                                                        name="toward_store"
                                                                        value="{{ $payment->toward_store }}"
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        // Initialize Flatpickr on both date fields
        flatpickr("#check_date", {
            dateFormat: "m-d-Y",
            allowInput: true
        });

        flatpickr("#paid_at_date", {
            dateFormat: "m-d-Y",
            allowInput: true
        });
    </script>
@endsection
