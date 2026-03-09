@extends('admin.layouts.app')

@section('content')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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
    </style>

    <div class="d-flex flex-column flex-column-fluid">

        <div class="custom-app-toolbar">
            <div class="left">
                <p>Event Purchase History </p>
                <ul>
                    <li>
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                    </li>
                    <li>
                        <a href="#">Event Purchase History</a>
                    </li>
                </ul>
            </div>
            <div class="right">
                {{-- <div class="card-toolbar mb-3">
                    <a href="{{ route('admin.event_orders_export', request()->query()) }}" class="btn btn-success">
                        <i class="fa fa-download"></i> Export CSV
                    </a>
                </div> --}}
                {{-- <button class="btn btn-success mb-3" style="background-color:green" data-bs-toggle="modal"
                    data-bs-target="#saleTicketModal">
                    <iadmin class="fa fa-plus"></iadmin> Purchase Ticket
                </button> --}}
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
                    <div class="container-fluid" id="table">
                        <div class="mb-4">
                            <form action="{{ route('admin.event_history') }}" method="GET"
                                class="form-inline row g-2 mt-2">

                                {{-- Date From --}}
                                {{-- <div class="col-md-2">
                                    <input type="text" id="from_date" name="from_date" class="form-control"
                                        placeholder="MM-DD-YYYY" value="{{ request('from_date') }}" autocomplete="off">
                                </div> --}}

                                {{-- Date To --}}
                                {{-- <div class="col-md-2">
                                    <input type="text" id="to_date" name="to_date" class="form-control"
                                        placeholder="MM-DD-YYYY" value="{{ request('to_date') }}" autocomplete="off">
                                </div> --}}

                                {{-- Event Filter --}}
                                <div class="col-md-2">
                                    <!-- Hidden input to store selected event_id -->
                                    <input type="hidden" name="event_id" id="selectedEventId"
                                        value="{{ request('event_id') }}">

                                    <!-- Custom searchable dropdown -->
                                    <input type="text" id="searchableEvent" class="form-control"
                                        placeholder="Select Event"
                                        value="{{ $events->firstWhere('id', request('event_id'))->title ?? '' }}"
                                        autocomplete="off">

                                    <!-- Dropdown suggestions -->
                                    <div id="eventSuggestions" class="list-group position-absolute w-100"
                                        style="z-index:1000; max-height:200px; overflow-y:auto;"></div>
                                </div>

                                {{-- Status Filter --}}
                                <div class="col-md-2">
                                    <select name="status" class="form-control" onchange="this.form.submit()">
                                        <option value="">-- Select Status --</option>
                                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid
                                        </option>
                                        <option value="free" {{ request('status') == 'free' ? 'selected' : '' }}>Free
                                        </option>
                                    </select>
                                </div>

                                {{-- Search --}}
                                <div class="col-md-2">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Search User / Email" value="{{ request('search') }}">
                                </div>

                                {{-- Per Page --}}
                                <div class="col-md-2">
                                    <select name="per_page" class="form-control" onchange="this.form.submit()">
                                        @foreach ([10, 25, 50, 100] as $size)
                                            <option value="{{ $size }}"
                                                {{ request('per_page', 10) == $size ? 'selected' : '' }}>
                                                Show {{ $size }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2 d-flex gap-2">
                                    <button type="submit" class="btn btn-success flex-fill">Filter</button>
                                    <a href="{{ route('admin.event_history') }}"
                                        class="btn btn-primary flex-fill">Reset</a>
                                </div>
                            </form>
                        </div>


                        <table class="table align-middle table-row-dashed fs-6 gy-5">
                            <thead class="data_tables">
                                <tr>
                                    <th>#</th>
                                    <th>User Name</th>
                                    <th>Email</th>
                                    <th>Event Name</th>
                                    <th>QTY</th>
                                    <th>Amount</th>
                                    <th>Payment Date</th>
                                    {{-- <th>Currency</th> --}}
                                    <th>Status</th>
                                    <th>Last Updated By</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="fw-semibold text-gray-600">
                                @foreach ($orders as $index => $payment)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if ($payment->user)
                                                {{ $payment->user->prefix . ' ' . $payment->user->first_name . ' ' . $payment->user->last_name }}
                                            @else
                                            @endif
                                            {{-- <td>{{ $payment->user->prefix.' '.$payment->user->first_name.' '.$payment->user->last_name  ?? ' ' }}</td> --}}
                                        <td>{{ $payment->user->email ?? ' ' }}</td>
                                        <td>{{ \Illuminate\Support\Str::words($payment->event->title ?? '', 3, '...') }} </td>
                                        <td>{{ $payment->qty ?? ' ' }}</td>
                                        <td>${{ $payment->amount ?? ' ' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($payment->purchased_at)->format('d/m/Y') }}</td>
                                        {{-- <td>{{ $payment->currency ?? ' ' }}</td> --}}
                                        <td>
                                            @if ($payment->status == 'paid')
                                                Paid
                                            @else
                                                Free
                                            @endif
                                        </td>
                                        <td>{{ $payment->last_update ?? ' ' }}</td>
                                        <td class="text-center">
                                            {{-- <i class="fa fa-eye" style="font-size: 20px; cursor: pointer;"
                                                data-bs-toggle="modal" data-bs-target="#eventModal{{ $payment->id }}">
                                            </i> --}}

                                            <button type="button" class="btn btn-sm" style="background-color: #00315C; "
                                                data-bs-toggle="modal" data-bs-target="#eventModal{{ $payment->id }}">
                                                <i class="fa fa-eye" style="color:#ffff"></i>
                                            </button>

                                            <button type="button" class="btn btn-sm mt-2"
                                                style="background-color: #1ae94e; " data-bs-toggle="modal"
                                                data-bs-target="#eventEditModal{{ $payment->id }}">
                                                <i class="fa fa-edit" style="color:#ffff"></i>
                                            </button>

                                        </td>
                                    </tr>


                                    <div class="modal fade" id="eventModal{{ $payment->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">

                                                <div class="modal-header  text-white" style="background-color: #00315C">
                                                    <h4 class="modal-title" style="color: #fff">
                                                        Event Order Details: {{ $payment->user->first_name ?? '' }}
                                                        {{ $payment->user->last_name ?? '' }}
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
                                                    </div>

                                                    <!-- Transaction Info -->
                                                    <div class="info-section">
                                                        <div class="section-title text-success">💳 Transaction Details
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <ul class="list-group list-group-flush">

                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Payment Method:</strong>
                                                                    <span
                                                                        class="badge bg-secondary">{{ ucfirst($payment->payment_gateway ?? ' ') }}</span>
                                                                </li>

                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Paid Amount For Event ($):</strong>
                                                                    <span>${{ number_format($payment->amount, 2) }}</span>
                                                                </li>

                                                                @if ($payment->payment_gateway === 'card')
                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between">
                                                                        <strong>Card Number:</strong>
                                                                        <span>{{ $payment->card_number ?? 'N/A' }}</span>
                                                                    </li>
                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between">
                                                                        <strong>Card Amount ($):</strong>
                                                                        <span>${{ number_format($payment->card_amount, 2) }}</span>
                                                                    </li>
                                                                @endif

                                                                @if ($payment->payment_gateway === 'cash')
                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between">
                                                                        <strong>Cash Amount:</strong>
                                                                        <span>${{ number_format($payment->cash_amount, 2) }}</span>
                                                                    </li>
                                                                @endif

                                                                @if ($payment->payment_gateway === 'check')
                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between">
                                                                        <strong>Check Number:</strong>
                                                                        <span>{{ $payment->check_number ?? 'N/A' }}</span>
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

                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Toward Membership ($):</strong>
                                                                    <span>${{ number_format($payment->toward_membership, 2) }}</span>
                                                                </li>
                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Toward Donation ($):</strong>
                                                                    <span>${{ number_format($payment->toward_donation, 2) }}</span>
                                                                </li>
                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Toward Store ($):</strong>
                                                                    <span>${{ number_format($payment->toward_store, 2) }}</span>
                                                                </li>
                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Miscellaneous ($):</strong>
                                                                    <span>${{ number_format($payment->miscellaneous, 2) }}</span>
                                                                </li>

                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Paid On:</strong>
                                                                    <span>{{ \Carbon\Carbon::parse($payment->purchased_at)->format('F d, Y') }}</span>
                                                                </li>
                                                            </ul>
                                                        </div>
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
                                                        <p><strong>Comment:</strong> {{ $payment->admin_notes ?? ' ' }}</p>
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

                                    <div class="modal fade" id="eventEditModal{{ $payment->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">

                                                <div class="modal-header text-white" style="background-color: #00315C">
                                                    <h4 class="modal-title" style="color: #fff">
                                                        Edit Transaction Details
                                                    </h4>
                                                    <button type="button" class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal"></button>
                                                </div>

                                                <form action="{{ route('admin.event_history.update') }}" method="POST">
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
                                                                    <strong>Event Amount ($):</strong>
                                                                    <input type="number" min="0.00" step="0.01"
                                                                        name="amount" value="{{ $payment->amount }}"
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
                                                                    <strong>Toward store ($):</strong>
                                                                    <input type="number" min="0.00" step="0.01"
                                                                        name="toward_event"
                                                                        value="{{ $payment->toward_store }}"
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
                                                                        name="purchased_at"
                                                                        value="{{ \Carbon\Carbon::parse($payment->purchased_at)->format('m-d-Y') }}"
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

                        <div class="col-md-12 d-flex justify-content-between align-items-center mt-3">
                            <div>
                                Showing
                                <strong>{{ $orders->firstItem() }}</strong>
                                to
                                <strong>{{ $orders->lastItem() }}</strong>
                                of
                                <strong>{{ $orders->total() }}</strong>
                                records
                            </div>
                            <div>
                                {!! $orders->links() !!}
                            </div>
                        </div>



                    </div>
                </div>

            </div>
        </div>
    </div>
    @include('admin.event_management.event.saleTicketForm')
    <script>
        $(document).ready(function() {
            $('#userSelect').select2({
                placeholder: 'Search for a user...',
                // allowClear: true,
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
                dropdownParent: $('#saleTicketModal')
            });

            let isSelect2Initialized = false;

            $('#saleTicketModal').on('shown.bs.modal', function() {
                if (!isSelect2Initialized) {
                    $('#eventSelect').select2({
                        theme: 'bootstrap-5',
                        // placeholder: "-- Select Event --",
                        allowClear: false,
                        dropdownParent: $('#saleTicketModal .modal-content')
                    });
                    isSelect2Initialized = true;
                }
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

        $(document).ready(function() {
            $('.getEventDetails').on('change', function() {
                const eventId = $(this).val();

                $.ajax({
                    url: "/admin/events/" + eventId + "/get/ticket-availability",
                    type: "GET",
                    data: {
                        user_id: selectedUserId
                    },
                    dataType: "json",
                    success: function(event) {
                        // alert(event.number_of_tickets);
                        $('input[name="availability"]').val(event.number_of_tickets);
                        $('input[name="price"]').val(event.price);
                        const qty = parseInt($('input[name="qty"]').val()) || 1;
                        const total = qty * event.price;
                        $('input[name="total_amount"]').val(total.toFixed(2));
                        //   $('input[name="last_name"]').val(user.last_name);
                        //   $('input[name="email"]').val(user.email);
                        //   $('input[name="username"]').val(user.username);
                        //   $('input[name="phone"]').val(user.mobile_number);
                        //   $('input[name="organization"]').val(user.company);
                        //   $('input[name="city"]').val(user.city);
                        //   $('input[name="state"]').val(user.state);
                        //   $('input[name="postal_code"]').val(user.postal_code);
                        //   $('textarea[name="address1"]').val(user.address);
                    },
                    error: function() {
                        Swal.fire('Error', 'Failed to fetch event details.', 'error');
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            function toggleUserFields() {
                const selected = $('input[name="user_type"]:checked').val();

                if (selected === 'existing') {
                    $('#existingUserSection').show();
                    $('#old_user').show();
                    $('#new_user').hide();
                    $('input[name="new_postal_code"]').prop('required', false);
                    $('input[name="postal_code"]').prop('required', true);
                    // $('#old_user').show().find('[name="postal_code"]').attr('required', true);
                    // $('#new_user').hide().find('[name="postal_code"]').removeAttr('required');
                    // $('#newUserFields').hide();
                } else {
                    $('#existingUserSection').hide();
                    $('#old_user').hide();
                    $('#new_user').show();
                    $('input[name="new_postal_code"]').prop('required', true);
                    $('input[name="postal_code"]').prop('required', false);
                    // $('#newUserFields').show();
                    // $('#new_user').show().find('[name="postal_code"]').attr('required', true);
                    // $('#old_user').hide().find('[name="postal_code"]').removeAttr('required');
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
            $('#saleTicketForm').on('submit', function(e) {
                e.preventDefault();
                let $btn = $(this).find('button[type="submit"]');
                const originalText = $btn.text();
                $btn.prop('disabled', true).text('Saving...');

                const formData = new FormData(this);

                $.ajax({
                    url: "{{ route('admin.events.manual_sale') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        if (res.status === 'success') {
                            Swal.fire('Success', res.message, 'success')
                                .then(() => window.location.reload());
                        } else {
                            Swal.fire('Error', res.message, 'error');
                            $btn.prop('disabled', false).text(originalText);
                        }
                    },
                    error: function(xhr) {
                        let msg = 'Something went wrong!';
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        Swal.fire('Error', msg, 'error');
                        $btn.prop('disabled', false).text(originalText);
                    }
                });

            });
        });
    </script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script>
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
    </script>

    <script>
        $(document).ready(function() {
            function calculateTotal() {
                const qty = parseInt($('input[name="qty"]').val()) || 0;
                const price = parseFloat($('input[name="price"]').val()) || 0;
                const total = qty * price;
                $('input[name="total_amount"]').val(total.toFixed(2));
            }

            $('input[name="qty"], input[name="price"]').on('input', function() {
                calculateTotal();
            });

            // Run once on page load if needed
            calculateTotal();
        });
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

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

    <script>
        $('#paid_at_date').datepicker({
            format: "mm-dd-yyyy",
            autoclose: true,
            todayHighlight: true,
            orientation: "bottom auto"
        });

        $('#from_date').datepicker({
            format: "mm-dd-yyyy",
            autoclose: true,
            todayHighlight: true,
            orientation: "bottom auto"
        });

        $('#to_date').datepicker({
            format: "mm-dd-yyyy",
            autoclose: true,
            todayHighlight: true,
            orientation: "bottom auto"
        });
    </script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchableEvent');
            const suggestions = document.getElementById('eventSuggestions');
            const selectedEventId = document.getElementById('selectedEventId');
            const events = @json($events);

            // On input, show matching events
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase();
                suggestions.innerHTML = '';
                if (query.length === 0) return;

                const filtered = events.filter(e => e.title.toLowerCase().includes(query));
                filtered.forEach(event => {
                    const div = document.createElement('div');
                    div.classList.add('list-group-item', 'list-group-item-action');
                    div.textContent = event.title;
                    div.dataset.id = event.id;
                    div.addEventListener('click', function() {
                        searchInput.value = event.title;
                        selectedEventId.value = event.id;
                        suggestions.innerHTML = '';
                    });
                    suggestions.appendChild(div);
                });
            });

            // Hide suggestions when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !suggestions.contains(e.target)) {
                    suggestions.innerHTML = '';
                }
            });
        });
    </script>

    <style>
        .list-group-item:hover {
            cursor: pointer;
            background-color: #f0f0f0;
        }
    </style>
@endsection
