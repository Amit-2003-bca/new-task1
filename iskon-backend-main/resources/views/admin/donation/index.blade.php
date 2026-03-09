@extends('admin.layouts.app')

@section('content')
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
            background: linear-gradient(to right, #B84637, #B84637);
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
                <p>Donation</p>
                <ul>
                    <li>
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                    </li>
                    <li>
                        <a href="#">Donation</a>
                    </li>
                </ul>
            </div>
            <div class="right">
                {{-- @php
                    $adminUser = auth()->guard('admin')->user();
                @endphp
                @if ($adminUser->hasRole('Super Admin') || $adminUser->can('donations-create'))
                    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addDonationModal">
                        <i class="fa fa-plus" aria-hidden="true"></i> Add Donation
                    </button>
                @endif --}}
                {{-- @can('staff-create')
                    <a href="{{ route('admin.subscription.create') }}" class="btn btn-primary">
                        Create Staff
                    </a>
                @endcan --}}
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
                <form method="GET" action="{{ route('admin.donation.index') }}"
                    class="row g-3 align-items-end mt-4 p-3 bg-light rounded shadow-sm">

                    {{-- Start Date --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-muted">From</label>
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>

                    {{-- End Date --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-muted">To</label>
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>

                    {{-- Email --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-muted">Email</label>
                        <input type="text" name="email" class="form-control" value="{{ request('email') }}"
                            placeholder="Search by email">
                    </div>

                    {{-- Buttons --}}
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn text-white w-100" style="background-color: #B84637">
                            <i class="fas fa-filter me-1 text-white"></i> Filter
                        </button>

                        <a href="{{ route('admin.donation.index') }}" class="btn btn-secondary w-100">
                            <i class="fas fa-undo me-1"></i> Reset
                        </a>
                    </div>

                </form>



                @include('admin.layouts.alert_message')
                <div class="card mt-4">


                    <div class="card-body pt-0" id="table">

                        {{-- <form action="{{ route('admin.donations.export') }}" method="GET" class="text-end  mt-5 py-4">
                            <input type="hidden" name="payment_status" value="{{ request('payment_status') }}">
                            <input type="hidden" name="start_date" value="{{ request('start_date') }}">
                            <input type="hidden" name="end_date" value="{{ request('end_date') }}">
                            <button type="submit" class="btn btn-success"><i class="fas fa-file-export"></i> Export
                                CSV</button>
                        </form> --}}

                        <table id="dataTable2"
                            class="table table-hover table-bordered table-striped align-middle fs-6 gy-5">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th class="text-center">Name</th>
                                    <th class="text-center">Email</th>
                                    <th class="text-center">Donation Amount</th>

                                    <th class="text-center">Payment Date</th>

                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="fw-semibold text-gray-600">
                                @foreach ($data as $index => $payment)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td class="text-center">{{ $payment->full_name ?? ' ' }}
                                        </td>
                                        <td class="text-center">{{ $payment->email ?? ' ' }}</td>

                                        <td class="text-center">₹ {{ $payment->donation_amount ?? ' ' }}</td>

                                        <td class="text-center">
                                            {{ \Carbon\Carbon::parse($payment->paid_date)->format('d, F, Y') }}</td>

                                        <td class="text-center">
                                            @if ($payment->payment_status == 'success')
                                                <span class="badge bg-success text-">Success</span>
                                            @else
                                                <span class="badge bg-danger">Failed</span>
                                            @endif
                                        </td>
                                        <td class="text-center">

                                            <button type="button" class="btn btn-sm" style="background-color: #B84637"
                                                data-bs-toggle="modal" data-bs-target="#donationModal{{ $payment->id }}">
                                                <i class="fa fa-eye" style="color:#ffff"></i>
                                            </button>
                                            {{-- <button type="button" class="btn btn-sm" style="background-color: #1ae94e; "
                                                data-bs-toggle="modal"
                                                data-bs-target="#paymentHistoryEditModal{{ $payment->id }}">
                                                <i class="fa fa-edit" style="color:#ffff"></i>
                                            </button> --}}
                                        </td>
                                    </tr>

                                    <!-- Donation Fullscreen Modal -->
                                    <div class="modal fade" id="donationModal{{ $payment->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">

                                                <div class="modal-header  text-white" style="background-color: #8F2F24">
                                                    <h4 class="modal-title" style="color: #fff">
                                                        </i>Donation Details: {{ $payment->full_name ?? '' }}

                                                    </h4>
                                                    <button type="button" class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">

                                                    <!-- Personal Info -->
                                                    <div class="info-section">
                                                        <div class="section-title text-primary mb-3">
                                                            👤 Personal Information
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-4 mb-2">
                                                                <strong>Full Name</strong><br>
                                                                {{ $payment->full_name ?? '-' }}
                                                            </div>

                                                            <div class="col-md-4 mb-2">
                                                                <strong>Email</strong><br>
                                                                {{ $payment->email ?? '-' }}
                                                            </div>

                                                            <div class="col-md-4 mb-2">
                                                                <strong>Phone</strong><br>
                                                                {{ $payment->phone ?? '-' }}
                                                            </div>

                                                            <div class="col-md-4 mb-2">
                                                                <strong>Address</strong><br>
                                                                {{ $payment->user?->address ?? '-' }}
                                                            </div>

                                                            <div class="col-md-4 mb-2">
                                                                <strong>City</strong><br>
                                                                {{ $payment->user?->city ?? '-' }}
                                                            </div>

                                                            <div class="col-md-4 mb-2">
                                                                <strong>State</strong><br>
                                                                {{ $payment->user?->state ?? '-' }}
                                                            </div>

                                                            <div class="col-md-4 mb-2">
                                                                <strong>Postal Code</strong><br>
                                                                {{ $payment->user?->postal_code ?? '-' }}
                                                            </div>

                                                            <div class="col-md-4 mb-2">
                                                                <strong>Country</strong><br>
                                                                {{ $payment->user?->country ?? '-' }}
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <!-- Transaction Info -->
                                                    <div class="info-section">
                                                        <div class="section-title text-success">💳 Transaction Details
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <ul class="list-group list-group-flush">

                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Payment Status:</strong>
                                                                    <span
                                                                        class="badge bg-secondary">{{ ucfirst($payment->payment_status ?? ' ') }}</span>
                                                                </li>

                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Donated Amount:</strong>
                                                                    <span>₹
                                                                        {{ number_format($payment->donation_amount, 2) }}</span>
                                                                </li>

                                                                @if ($payment->transaction_id)
                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between">
                                                                        <strong>Transaction ID:</strong>
                                                                        <span>{{ $payment->transaction_id ?? ' ' }}</span>
                                                                    </li>
                                                                @endif



                                                                <li class="list-group-item d-flex justify-content-between">
                                                                    <strong>Paid On:</strong>
                                                                    <span>{{ \Carbon\Carbon::parse($payment->paid_date)->format('d F, Y') }}</span>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>



                                                    <!-- Other Info -->
                                                    <div class="info-section">
                                                        <div class="section-title text-primary">📝 Additional Information
                                                        </div>
                                                        <p><strong>Donation Type:</strong>
                                                            {{ $payment->donation_type ?? ' ' }}</p>
                                                        <p><strong>Purpose:</strong> {{ $payment->purpose ?? ' ' }}</p>
                                                        {{-- <p><strong>Confmirmation Code:</strong> {{ $payment->confirmation_code ?? ' ' }}</p> --}}
                                                    </div>

                                                </div>

                                                <div class="modal-footer justify-content-between">
                                                    {{-- <span class="text-muted">Donation ID: #{{ $payment->id }}</span> --}}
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

                                    <div class="modal fade" id="editAmountModal{{ $payment->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">

                                                <div class="modal-header text-white" style="background-color: #001f3f;">
                                                    <h5 class="modal-title">💰 Edit Donation Amount</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>

                                                <form
                                                    onsubmit="event.preventDefault(); updateAmount({{ $payment->id }});">
                                                    <div class="modal-body">
                                                        <label class="form-label">Amount (in $)</label>
                                                        <input type="number" min="0"
                                                            id="amountInput{{ $payment->id }}" class="form-control"
                                                            value="{{ $payment->paid_amount }}">
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Cancel</button>
                                                    </div>
                                                </form>

                                            </div>
                                        </div>
                                    </div>


                                    <div class="modal fade" id="paymentHistoryEditModal{{ $payment->id }}"
                                        tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">

                                                <div class="modal-header text-white" style="background-color: #00315C">
                                                    <h4 class="modal-title" style="color: #fff">
                                                        Edit Transaction Details
                                                    </h4>
                                                    <button type="button" class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal"></button>
                                                </div>

                                                <form action="{{ route('admin.donation.update') }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="id" value="{{ $payment->id }}">
                                                    <div class="modal-body">
                                                        <div class="info-section">
                                                            <div class="section-title text-success mb-3">💳 </div>

                                                            <ul class="list-group list-group-flush">
                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Payment Method:</strong>
                                                                    <select name="payment_gateway"
                                                                        class="form-select w-50">
                                                                        <option value="paypal"
                                                                            {{ $payment->payment_status == 'paypal' ? 'selected' : '' }}>
                                                                            PayPal</option>
                                                                        <option value="card"
                                                                            {{ $payment->payment_status == 'card' ? 'selected' : '' }}>
                                                                            Card</option>
                                                                        <option value="cash"
                                                                            {{ $payment->payment_status == 'cash' ? 'selected' : '' }}>
                                                                            Cash</option>
                                                                        <option value="check"
                                                                            {{ $payment->payment_status == 'check' ? 'selected' : '' }}>
                                                                            Check</option>
                                                                    </select>
                                                                </li>
                                                                @if ($payment->payment_status === 'paypal')
                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between align-items-center">
                                                                        <strong>Transaction ID:</strong>
                                                                        <input type="text" name="transaction_id"
                                                                            value="{{ $payment->transaction_id }}"
                                                                            class="form-control w-50" readonly>
                                                                    </li>
                                                                @endif
                                                                @if ($payment->payment_status === 'card')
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
                                                                            step="1.00" name="card_amount"
                                                                            value="{{ $payment->card_amount }}"
                                                                            class="form-control w-50">
                                                                    </li>
                                                                @endif
                                                                @if ($payment->payment_status === 'cash' || $payment->payment_status === 'offline')
                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between align-items-center">
                                                                        <strong>Cash Amount ($):</strong>
                                                                        <input type="number" min="0.00"
                                                                            step="1.00" name="cash_amount"
                                                                            value="{{ number_format($payment->cash_amount, 2) }}"
                                                                            class="form-control w-50">
                                                                    </li>
                                                                @endif
                                                                @if ($payment->payment_status === 'check')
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
                                                                            step="1.00" name="check_amount"
                                                                            value="{{ number_format($payment->check_amount, 2) }}"
                                                                            class="form-control w-50">
                                                                    </li>

                                                                    <li
                                                                        class="list-group-item d-flex justify-content-between align-items-center">
                                                                        <strong>Check Date:</strong>
                                                                        <input type="text" id="check_date2"
                                                                            name="check_date"
                                                                            value="{{ $payment->check_date ? \Carbon\Carbon::parse($payment->check_date)->format('m-d-Y') : '' }}"
                                                                            class="form-control w-50" autocomplete="off">
                                                                    </li>
                                                                @endif
                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Donation Amount ($):</strong>
                                                                    <input type="number" min="0.00" step="1.00"
                                                                        name="donation_amount"
                                                                        value="{{ number_format($payment->donation_amount, 2) }}"
                                                                        class="form-control w-50">
                                                                </li>

                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Toward Membership ($):</strong>
                                                                    <input type="number" min="0.00" step="1.00"
                                                                        name="toward_donation"
                                                                        value="{{ number_format($payment->toward_membership, 2) }}"
                                                                        class="form-control w-50">
                                                                </li>

                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Toward Event ($):</strong>
                                                                    <input type="number" min="0.00" step="1.00"
                                                                        name="toward_event"
                                                                        value="{{ number_format($payment->toward_event, 2) }}"
                                                                        class="form-control w-50">
                                                                </li>

                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Toward Store ($):</strong>
                                                                    <input type="number" min="0.00" step="1.00"
                                                                        name="toward_store"
                                                                        value="{{ number_format($payment->toward_store, 2) }}"
                                                                        class="form-control w-50">
                                                                </li>

                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <strong>Miscellaneous ($):</strong>
                                                                    <input type="number" min="0.00" step="1.00"
                                                                        name="miscellaneous"
                                                                        value="{{ number_format($payment->miscellaneous, 2) }}"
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
                                                                        name="paid_date"
                                                                        value="{{ \Carbon\Carbon::parse($payment->paid_date)->format('m-d-Y') }}"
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

                        <div class="d-flex justify-content-end mt-3">
                            {{ $data->withQueryString()->links() }}
                        </div>

                        <div class="mt-2">
                            Showing <strong>{{ $data->firstItem() }}</strong> to
                            <strong>{{ $data->lastItem() }}</strong> of
                            <strong>{{ $data->total() }}</strong> entries
                        </div>


                    </div>
                </div>

            </div>
        </div>
    </div>
    @include('admin.donation.donationForm')
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css"> --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/litepicker/dist/css/litepicker.css" />
    <script src="https://cdn.jsdelivr.net/npm/litepicker/dist/litepicker.js"></script>
    <script>
        // Initialize Start Date Picker
        const startPicker = new Litepicker({
            element: document.getElementById('start_date'),
            format: 'MM-DD-YYYY',
            dropdowns: {
                months: true,
                years: true
            },
            setup: (picker) => {
                picker.on('selected', (date) => {
                    const endInput = document.getElementById('end_date');
                    endInput.disabled = false; // Enable end date input

                    // Optional: auto-set end date picker with minDate = selected start date
                    new Litepicker({
                        element: endInput,
                        format: 'MM-DD-YYYY',
                        dropdowns: {
                            months: true,
                            years: true
                        },
                        minDate: date.clone() // Prevent selecting a date before start_date
                    });
                });
            }
        });
    </script>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/print-this@1.15.0/printThis.min.js"></script>

    <script>
        function printDonation(id) {
            const printContents = document.getElementById('print-area-' + id).innerHTML;
            const originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            location.reload(); // reload to restore event listeners (optional)
        }
    </script>
    <script>
        function updateAmount(id) {
            const amount = document.getElementById('amountInput' + id).value;

            fetch('/admin/donation/update-amount/' + id, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        paid_amount: amount
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Amount updated successfully!');
                        location.reload();
                    } else {
                        alert('Update failed.');
                    }
                })
                .catch(error => {
                    console.error(error);
                    alert('Something went wrong.');
                });
        }
    </script>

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
                dropdownParent: $('#addDonationModal')
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.getUserDetails').on('change', function() {
                const userId = $(this).val();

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
            function toggleUserFields() {
                const selected = $('input[name="user_type"]:checked').val();

                if (selected === 'existing') {
                    $('#existingUserSection').show();
                    $('#old_user').show();
                    $('#new_user').hide();

                    $('#old_user').show().find('[name="postal_code"]').attr('required', true);
                    $('#new_user').hide().find('[name="postal_code"]').removeAttr('required');
                    // $('#newUserFields').hide();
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
            $('#addDonationForm').on('submit', function(e) {
                e.preventDefault();
                let $btn = $(this).find('button[type="submit"]');
                const originalText = $btn.text();
                $btn.prop('disabled', true).text('Saving...');

                const formData = new FormData(this);

                $.ajax({
                    url: "{{ route('admin.donations.store') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        Swal.fire('Success', res.message || 'Donation added!', 'success')
                            .then(() => window.location.reload());
                    },
                    error: function(xhr) {
                        let msg = 'Something went wrong!';
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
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

        $('#check_date2').datepicker({
            format: "mm-dd-yyyy",
            autoclose: true,
            todayHighlight: true
        });

        $('#paid_at_date').datepicker({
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
        // $(document).ready(function() {
        //     $('#state').select2({
        //         placeholder: "Select State",
        //         allowClear: true,
        //         theme: 'bootstrap-5', // Optional if you're using Bootstrap 5
        //         minimumInputLength: 2,
        //          dropdownParent: $('#addDonationModal')
        //     });

        //     $('#city').select2({
        //         placeholder: "Select City",
        //         allowClear: true
        //     });
        // });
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
@endsection
