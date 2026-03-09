@extends('admin.layouts.app')

@section('content')
    <style>
        .group-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8f9fa;
            padding: 6px 10px;
            border-radius: 6px;
            margin-bottom: 8px;
            border: 1px solid #dee2e6;
        }

        /* ===== Flatpickr HARD FIX ===== */

        /* Flatpickr + Bootstrap FINAL FIX */
        .flatpickr-calendar {
            z-index: 999999 !important;
        }

        .flatpickr-current-month {
            display: flex !important;
            align-items: center;
            gap: 6px;
        }

        .flatpickr-current-month select {
            pointer-events: auto !important;
            appearance: auto !important;
            background: transparent !important;
            border: 0 !important;
            box-shadow: none !important;
            padding: 0 18px 0 2px !important;
            cursor: pointer;
        }

        /* Bootstrap hover/focus conflict remove */
        .flatpickr-current-month select:hover,
        .flatpickr-current-month select:focus {
            background: transparent !important;
            box-shadow: none !important;
            outline: none !important;
        }

        /* Kill Bootstrap dropdown styles inside flatpickr */
        .flatpickr-calendar .dropdown,
        .flatpickr-calendar .dropdown-menu {
            display: none !important;
        }

        /* INPUT design safe */
        input.form-control.datepicker {
            background-color: #fff !important;
        }

        .flatpickr-prev-month,
        .flatpickr-next-month {
            display: none !important;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <div class="d-flex flex-column flex-column-fluid">

        <div class="custom-app-toolbar">
            <div class="left">
                <p>Membership Users</p>
                <ul>
                    <li>
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                    </li>
                    <li>
                        <a href="#">Subscription</a>
                    </li>
                </ul>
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
                <form method="GET" action="" class="row g-3 align-items-end mb-4">


                    <div class="col-md-3">
                        <select name="member_type" class="form-select">
                            <option value="">-- Membership Type --</option>
                            <option value="parent" {{ request('member_type') == 'parent' ? 'selected' : '' }}>Membership
                                List - Primary Only</option>
                            <option value="child" {{ request('member_type') == 'child' ? 'selected' : '' }}>Membership List
                                - Secondary Only</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="plan" class="form-select">
                            <option value="">-- All Plan --</option>
                            @foreach ($plans as $plan)
                                <option value="{{ $plan->id }}" {{ request('plan') == $plan->id ? 'selected' : '' }}>
                                    {{ $plan->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">---All Status---</option>
                            <optgroup label="Active ---">
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>All Active
                                    (include grace period)</option>
                                <option value="current" {{ request('status') == 'current' ? 'selected' : '' }}>Current
                                    (before grace period)</option>
                                <option value="renewal_due" {{ request('status') == 'renewal_due' ? 'selected' : '' }}>
                                    Renewal Due (within 30 days)</option>
                                <option value="past_due" {{ request('status') == 'past_due' ? 'selected' : '' }}>Past Due
                                    (within 60 days grace period)</option>
                                <option value="expiring_in_30_days"
                                    {{ request('status') == 'expiring_in_30_days' ? 'selected' : '' }}>Expiring in 30 Days
                                </option>
                                <option value="expiring_in_7_days"
                                    {{ request('status') == 'expiring_in_7_days' ? 'selected' : '' }}>Expiring in 7 Days
                                </option>
                            </optgroup>

                            <optgroup label="Not Active ---">
                                <option value="expired_1y" {{ request('status') == 'expired_1y' ? 'selected' : '' }}>
                                    Expired (beyond grace, less than 1 year)
                                </option>
                                <option value="expired_gt_1y" {{ request('status') == 'expired_gt_1y' ? 'selected' : '' }}>
                                    Expired (longer than 1 year)
                                </option>
                                @php
                                    $prevMonthName = \Carbon\Carbon::now()->subMonthNoOverflow()->format('F');
                                @endphp
                            <optgroup label="New (base  on Join Date) ---">
                                <option value="new_pre_month" {{ request('status') == 'new_pre_month' ? 'selected' : '' }}>
                                    New in Previous Calender Month ({{ $prevMonthName }})

                                </option>
                                <option value="new_number_days"
                                    {{ request('status') == 'new_number_days' ? 'selected' : '' }}>
                                    New w/in Number of Days
                                </option>
                                {{-- <option value="selected_date" {{ request('status') == 'selected_date' ? 'selected' : '' }}>
                                    New from Selected Date
                                </option> --}}
                            </optgroup>

                            <optgroup label="Renewed (base  on Date Paid) ---">
                                <option value="renewed_pre_month"
                                    {{ request('status') == 'renewed_pre_month' ? 'selected' : '' }}>
                                    Renewed in Previous Calender Month ({{ $prevMonthName }})
                                </option>
                                <option value="renewed_number_days"
                                    {{ request('status') == 'renewed_number_days' ? 'selected' : '' }}>
                                    Renewed w/in Number of Days
                                </option>
                                <option value="renewed_selected_date"
                                    {{ request('status') == 'renewed_selected_date' ? 'selected' : '' }}>
                                    Renewed from Selected Date
                                </option>
                            </optgroup>

                            <optgroup label="Other ---">
                                <option value="all_records" {{ request('status') == 'all_records' ? 'selected' : '' }}>
                                    All Records (find any records)
                                </option>
                                <option value="birthday_month"
                                    {{ request('status') == 'birthday_month' ? 'selected' : '' }}>
                                    Birthday in Current Month
                                </option>
                            </optgroup>

                        </select>

                    </div>
                    <div class="col-md-3" id="selected_date_wrapper" style="display: none;">
                        <input type="text" id="selectedDateInput" name="selected_date"
                            value="{{ request('selected_date') }}" class="form-control" placeholder="MM/DD/YY">
                    </div>
                    <div class="col-md-3" id="days_input_wrapper" style="display: none;">
                        <input type="number" name="days" value="{{ request('days') }}" class="form-control"
                            placeholder="Enter days">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Search by Last Name or Email">
                    </div>

                    <div class="col-md-3">
                        <input type="text" name="membership_number" value="{{ request('membership_number') }}"
                            class="form-control" placeholder="Search by Membership Number">
                    </div>

                    <div class="col-md-3">
                        <input type="text" name="buisness_name" value="{{ request('buisness_name') }}"
                            class="form-control" placeholder="Search by Buisness Name">
                    </div>

                    <div class="col-md-3">
                        <label for="joining_date_from" class="form-label">Joining Date From</label>
                        <input type="text" name="joining_date_from" id="joining_date_from" class="form-control"
                            placeholder="MM-DD-YYYY" value="{{ request('joining_date_from') }}" autocomplete="off">
                    </div>

                    <div class="col-md-3">
                        <label for="joining_date_to" class="form-label">Joining Date To</label>
                        <input type="text" name="joining_date_to" id="joining_date_to" class="form-control"
                            placeholder="MM-DD-YYYY" value="{{ request('joining_date_to') }}" autocomplete="off">
                    </div>
                    <div class="col-md-12 text-end">
                        <button class="btn btn-primary" type="submit">Filter</button>
                        <a href="{{ route('admin.customer') }}" class="btn btn-secondary">Reset</a>
                    </div>
                </form>

                @include('admin.layouts.alert_message')
                <div class="card">


                    <div class="card-body pt-0" id="table">

                        <table id=""
                            class="table table-hover table-bordered table-striped align-middle gy-5 mt-2">
                            <div class="text-end gap-3 mt-4">

                                {{-- <a href="{{ route('exportCSVMambership') }}" class="btn btn-warning">Export</a> --}}
                                <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#exportModal">
                                    Export
                                </button>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#importModal">
                                    Import CSV
                                </button>
                                @can('member-user-create')
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#addMemberModal">
                                        Add Member
                                    </button>
                                @endcan

                            </div>
                            <thead style="background-color:#00315C; color: white;">
                                <tr>
                                    <th>Membership No.</th>
                                    <th>User Name</th>
                                    <th>Email</th>
                                    <th>Membership Plan</th>
                                    <th>Primary member</th>
                                    <th>Start Plan</th>
                                    <th>Expire Plan</th>
                                    <th>Plan Status</th>
                                    <!-- <th>User Status</th> -->
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <form method="GET" action="" class="mb-3">
                                <label>Show
                                    <select name="per_page" onchange="this.form.submit()">
                                        <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                                        <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                                        <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                                        <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                                    </select>
                                    entries
                                </label>
                            </form>
                            <tbody class="fw-semibold text-gray-600">
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($data as $key => $item)
                                    <tr>
                                        <td>{{ $item->membership_number ?? 'Missing' }}</td>
                                        <!--<td>{{ $item->name }}</td>-->
                                        <td>
                                            @if ($item->user)
                                                {{ trim($item->user->prefix . ' ' . $item->user->first_name . ' ' . $item->user->last_name) ?: $item->user->company }}
                                            @else
                                            @endif
                                        </td>
                                        <td>{{ $item->user->email ?? '' }} </td>
                                      
                                        @if ($item->payment_type == 'comp')
                                            <td>{{ $item->plan->name . ' - Comp' ?? '' }}</td>
                                        @else
                                            <td>{{ $item->plan->name ?? '' }}</td>
                                        @endif
                                        <td>
                                            @if ($item->user && $item->user->parentUser)
                                                {{-- {{ $item->user->parentUser->first_name . ' ' . $item->user->parentUser->last_name }} --}}
                                                {{ trim($item->user->parentUser->prefix . ' ' . $item->user->parentUser->first_name . ' ' . $item->user->parentUser->last_name) ?: $item->user->parentUser->company }}
                                            @else
                                                Self
                                            @endif
                                        </td>
                                        <td>{{ $item->start_date ? \Carbon\Carbon::parse($item->start_date)->format('m/d/Y') : '' }}
                                        </td>

                                        <td>
                                            @if ($item->plan && $item->plan->is_lifetime)
                                                <span>Lifetime</span>
                                            @else
                                                {{ $item->end_date ? \Carbon\Carbon::parse($item->end_date)->format('m/d/Y') : '' }}
                                            @endif
                                        </td>
                                       
                                        <td>
                                            @if ($item->plan && $item->plan->is_lifetime)
                                                <span class="badge bg-info" style="color: #fff;">Lifetime</span>
                                            @else
                                                {{-- Existing logic for Active / Grace / Expired --}}
                                                @php
                                                    $today = \Carbon\Carbon::today();
                                                    $endDate = $item->end_date
                                                        ? \Carbon\Carbon::parse($item->end_date)
                                                        : null;
                                                    $graceEndDate = $item->grace_end_date
                                                        ? \Carbon\Carbon::parse($item->grace_end_date)
                                                        : ($endDate
                                                            ? $endDate->copy()->addDays(30)
                                                            : null);
                                                @endphp

                                                @if ($endDate && $endDate->gte($today))
                                                    <span class="badge bg-success">Active</span>
                                                @elseif ($endDate && $endDate->lt($today) && $graceEndDate && $graceEndDate->gte($today))
                                                    <span class="badge"
                                                        style="background-color: #6f42c1; color: #fff;">Grace</span>
                                                @else
                                                    <span class="badge bg-danger">Expired</span>
                                                @endif
                                            @endif
                                        </td>
                                        

                                        <td class="text-center">
                                            <div class="dropdown">
                                                <svg id="self_car_{{ $key }}"
                                                    class="dropdown-toggle outline-none cursor-pointer" width="30"
                                                    height="30" viewBox="0 0 30 30" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg" data-toggle="dropdown"
                                                    aria-expanded="false" aria-haspopup="true">
                                                    <circle cx="15" cy="15" r="14.5" fill="white"
                                                        stroke="#E1E3EA" />
                                                    <path
                                                        d="M10.9993 13.6667C10.266 13.6667 9.66602 14.2667 9.66602 15C9.66602 15.7333 10.266 16.3333 10.9993 16.3333C11.7327 16.3333 12.3327 15.7333 12.3327 15C12.3327 14.2667 11.7327 13.6667 10.9993 13.6667ZM18.9993 13.6667C18.266 13.6667 17.666 14.2667 17.666 15C17.666 15.7333 18.266 16.3333 18.9993 16.3333C19.7327 16.3333 20.3327 15.7333 20.3327 15C20.3327 14.2667 19.7327 13.6667 18.9993 13.6667ZM14.9993 13.6667C14.266 13.6667 13.666 14.2667 13.666 15C13.666 15.7333 14.266 16.3333 14.9993 16.3333C15.7327 16.3333 16.3327 15.7333 16.3327 15C16.3327 14.2667 15.7327 13.6667 14.9993 13.6667Z"
                                                        fill="#5E6278" />
                                                </svg>

                                                <div class="dropdown-more-details menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4 mt-10 new-dp1 dropdown-menu"
                                                    id="sey_{{ $key }}"
                                                    aria-labelledby="self_car_{{ $key }}">
                                                    <div class="menu-item px-3">


                                                        <a href="javascript:void(0);" class="menu-link px-3 view-user"
                                                            data-id="{{ $item->id }}" data-bs-toggle="modal"
                                                            data-bs-target="#viewUserModal">
                                                            <i class="fa fa-eye"></i>
                                                            View
                                                        </a>

                                                        


                                                        @can('member-user-edit')
                                                        <a href="javascript:void(0);" class="menu-link px-3 view-user"
                                                            onclick="editMembership({{ $item->id }})">
                                                            <i class="fa fa-edit"></i>
                                                            Edit Membership
                                                        </a>
                                                            <a href="javascript:void(0);" class="menu-link px-3 add-notes"
                                                                data-id="{{ $item->user_id }}" data-bs-toggle="modal"
                                                                data-bs-target="#adminNotesModal">
                                                                <i class='far fa-sticky-note'></i>
                                                                Add Notes
                                                            </a>

                                                            <a href="javascript:void(0);" class="menu-link px-3 view-user"
                                                                data-id="{{ $item->id }}" data-bs-toggle="modal"
                                                                data-bs-target="#updateRenewalDate">
                                                                <i class='far fa-sticky-note'></i>
                                                                Update Renewal Date
                                                            </a>

                                                            <a href="javascript:void(0);" class="menu-link px-3 view-user"
                                                                data-id="{{ $item->id }}" data-bs-toggle="modal"
                                                                data-bs-target="#updateDeceased">
                                                                <i class='far fa-sticky-note'></i>
                                                                Deceased
                                                            </a>
                                                        @endcan
                                                        @can('member-user-delete')
                                                            <a class="menu-link px-3"
                                                                onclick="confirmDelete({{ $item->id }})">
                                                                <i class="fa fa-trash"></i>
                                                                Delete
                                                            </a>
                                                            <form action="{{ route('admin.memberUserDestroy', $item->id) }}"
                                                                id="delete_form_{{ $item->id }}" method="POST">
                                                                @method('DELETE')
                                                                @csrf
                                                            </form>
                                                        @endcan
                                                        @can('member-user-renew-plan')
                                                            @php
                                                                $today = \Carbon\Carbon::today();
                                                                $endDate = $item->end_date
                                                                    ? \Carbon\Carbon::parse($item->end_date)
                                                                    : null;
                                                                $graceEndDate = $item->grace_end_date
                                                                    ? \Carbon\Carbon::parse($item->grace_end_date)
                                                                    : ($endDate
                                                                        ? $endDate->copy()->addDays(30)
                                                                        : null);
                                                            @endphp
                                                            <a href="javascript:void(0);"
                                                                class="menu-link px-3 renew-membership"
                                                                data-id="{{ $item->id }}" data-bs-toggle="modal"
                                                                data-bs-target="#renewMembershipModal">
                                                                <i class="fa fa-sync"></i> Renew
                                                            </a>
                                                           
                                                        @endcan
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-md-12 d-flex justify-content-center">
                                {!! $data->links() !!}
                            </div>
                            <div class="mt-2">
                                Showing <strong>{{ $data->firstItem() }}</strong> to
                                <strong>{{ $data->lastItem() }}</strong> of
                                <strong>{{ $data->total() }}</strong> entries
                            </div>
                        </div>
                        <hr>
                        <div class="offcanvas offcanvas-end" tabindex="-1" id="userDetailDrawer">
                            <div class="offcanvas-header">
                                <h5 class="offcanvas-title">User Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                            </div>
                            <div class="offcanvas-body" id="userDetailContent">
                                <p>Loading...</p>
                            </div>
                        </div>
                        <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('admin.memberShipData.import') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="importModalLabel">Import Users</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="csv_file" class="form-label">Choose CSV File</label>
                                                <input type="file" name="csv_file" class="form-control"
                                                    id="csv_file" accept=".csv" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Import</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>


                        <!-- Export Modal (Grouped like screenshot) -->
                        <div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <form id="exportForm" method="POST"
                                    action="{{ route('exportCSVMambershipSelected') }}">
                                    @csrf

                                    <input type="hidden" name="status" value="{{ request('status') }}">
                                    <input type="hidden" name="plan" value="{{ request('plan') }}">
                                    <input type="hidden" name="member_type" value="{{ request('member_type') }}">
                                    <input type="hidden" name="days" value="{{ request('days') }}">
                                    <input type="hidden" name="selected_date" value="{{ request('selected_date') }}">
                                    <input type="hidden" name="joining_date_from"
                                        value="{{ request('joining_date_from') }}">
                                    <input type="hidden" name="joining_date_to"
                                        value="{{ request('joining_date_to') }}">
                                    <!-- Selected fields checkboxes -->

                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Membership CSV Export - Setup Selector</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="row">
                                                <!-- Membership Plan -->
                                                <div class="col-md-3">
                                                    <div class="group-header">
                                                        <h6>Membership Plan</h6>
                                                        <label for="select_all_plan">
                                                            <input type="checkbox" class="form-check-input group-select"
                                                                data-group="plan-group">
                                                            Check All</label>
                                                    </div>
                                                    <div class="plan-group">
                                                        <x-checkbox name="plan_name" label="Plan Name" />
                                                        {{-- <input class="form-check-input" type="checkbox" name="fields[]" value="plan_name" id="field_plan_name" >
                        <label class="form-check-label" for="field_plan_name">
                            Plan Name
                        </label> --}}
                                                        <x-checkbox name="plan_status" label="Plan Status" />
                                                        <x-checkbox name="type" label="Type (P/O)" />
                                                        <x-checkbox name="primary_member" label="Primary Member" />
                                                        <x-checkbox name="secondary_member" label="Second Member" />
                                                        <x-checkbox name="join_date" label="Join Date" />
                                                        <x-checkbox name="start_date" label="Start Date" />
                                                        <x-checkbox name="expire_date" label="Expire Date" />
                                                        <x-checkbox name="allow_member" label="Max Members" />
                                                        <x-checkbox name="life" label="Lifetime" />
                                                        <x-checkbox name="renewal_date" label="Renewal" />
                                                    </div>
                                                </div>

                                                <!-- Membership Record -->
                                                <div class="col-md-3">
                                                    <div class="group-header">
                                                        <h6>Membership Record</h6>
                                                        <label for="select_all_plan">
                                                            <input type="checkbox" class="form-check-input group-select"
                                                                data-group="membership-record-group">
                                                            Check All</label>
                                                    </div>
                                                    <div class="membership-record-group">
                                                        <x-checkbox name="membership_number" label="Membership Number" />
                                                        <x-checkbox name="mail_publications" label="Mail Publications" />
                                                        <x-checkbox name="amount_paid" label="Amount Paid" />
                                                        <x-checkbox name="duration_days" label="Duration" />
                                                        <x-checkbox name="date_paid" label="Date Paid" />
                                                        <x-checkbox name="payment_type" label="Payment Type" />
                                                        <x-checkbox name="renewal_date" label="Renewal Date" />
                                                        <x-checkbox name="acc_primary" label="Account Primary" />
                                                        <x-checkbox name="membership_tie_id" label="Membership Tie ID" />
                                                    </div>
                                                </div>

                                                <!-- Member Record - Person -->
                                                <div class="col-md-3">
                                                    <div class="group-header">
                                                        <h6>Person</h6>

                                                        <label for="select_all_plan">
                                                            <input type="checkbox" class="form-check-input group-select"
                                                                data-group="person-record-group">
                                                            Check All</label>
                                                    </div>
                                                    <div class="person-record-group">
                                                        <x-checkbox name="prefix" label="Name Prefix" />
                                                        <x-checkbox name="preferred_name" label="Preferred Name" />
                                                        <x-checkbox name="middle" label="Middle Name" />
                                                        <x-checkbox name="maiden_name" label="Maiden Name" />
                                                        <x-checkbox name="use_maiden" label="Use Maiden Name" />
                                                        <x-checkbox name="first_name" label="First Name" />
                                                        <x-checkbox name="username" label="Username" />
                                                        <x-checkbox name="last_name" label="Last Name" />
                                                        <x-checkbox name="suffix" label="Name Suffix" />
                                                    </div>
                                                </div>

                                                <!-- Member Record - Main Contact -->
                                                <div class="col-md-3">
                                                    <div class="group-header">
                                                        <h6>Main Contact Info</h6>
                                                        <label for="select_all_plan">
                                                            <input type="checkbox" class="form-check-input group-select"
                                                                data-group="main-contact-info-group">
                                                            Check All</label>
                                                    </div>
                                                    <div class="main-contact-info-group">
                                                        <x-checkbox name="address" label="Address 1" />
                                                        <x-checkbox name="address2" label="Address 2" />
                                                        <x-checkbox name="city" label="City" />
                                                        <x-checkbox name="state" label="State" />
                                                        <x-checkbox name="postal_code" label="Postal Code" />
                                                        <x-checkbox name="country" label="Country" />
                                                        <x-checkbox name="mobile_number" label="Phone Number" />
                                                        <x-checkbox name="cell_phone" label="Cell Phone" />
                                                        <x-checkbox name="int_phone" label="Intl. Phone" />
                                                        <x-checkbox name="email" label="Email" />

                                                        <x-checkbox name="website" label="Website" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mt-4">
                                                <!-- Alternate Contact Info -->
                                                <div class="col-md-3">
                                                    <div class="group-header">
                                                        <h6>Alternate Contact Info</h6>
                                                        <label for="select_all_plan">
                                                            <input type="checkbox" class="form-check-input group-select"
                                                                data-group="alt-contact-info-group">
                                                            Check All</label>
                                                    </div>
                                                    <div class="alt-contact-info-group">
                                                        <x-checkbox name="alt_address" label="Alt. Address 1" />
                                                        <x-checkbox name="alt_address2" label="Alt. Address 2" />
                                                        <x-checkbox name="alt_city" label="Alt. City" />
                                                        <x-checkbox name="alt_state" label="Alt. State" />
                                                        <x-checkbox name="alt_postal_code" label="Alt. Postal Code" />
                                                        <x-checkbox name="alt_country" label="Alt. Country" />
                                                        <x-checkbox name="alt_email" label="Alt. Email" />
                                                        <x-checkbox name="alt_phone" label="Alt. Phone" />
                                                    </div>
                                                </div>

                                                <!-- Member List Preferences -->
                                                {{-- <div class="col-md-3">
                        <h6>Member List Preferences</h6>
                        <label for="select_all_plan">
                            <input type="checkbox" class="form-check-input group-select" data-group="member-list-pre-group" >
                        Select All</label>
                        <div class="member-list-pre-group">
                        <x-checkbox name="show_name" label="Show Name" />
                        <x-checkbox name="show_address" label="Show Address" />
                        <x-checkbox name="show_email" label="Show Email" />
                        <x-checkbox name="show_phone" label="Show Phone" />
                        <x-checkbox name="show_website" label="Show Website" />
                    </div>
                    </div> --}}

                                                <!-- Misc. Info -->
                                                <div class="col-md-3">
                                                    <div class="group-header">
                                                        <h6>Misc. Info</h6>
                                                        <label for="select_all_plan">
                                                            <input type="checkbox" class="form-check-input group-select"
                                                                data-group="misc-info-group">
                                                            Check All</label>
                                                    </div>
                                                    <div class="misc-info-group">
                                                        <x-checkbox name="active" label="Active" />
                                                        <x-checkbox name="dob" label="Birth Date" />
                                                        <x-checkbox name="is_deceased" label="Deceased" />
                                                    </div>
                                                </div>

                                                <!-- Admin Info -->
                                                <div class="col-md-3">
                                                    <div class="group-header">
                                                        <h6>Admin. Info</h6>
                                                        <label for="select_all_plan">
                                                            <input type="checkbox" class="form-check-input group-select"
                                                                data-group="admin-info-group">
                                                            Check All</label>
                                                    </div>
                                                    <div class="admin-info-group">
                                                        {{-- <x-checkbox name="num_logins" label="Number of Logins" /> --}}
                                                        <x-checkbox name="last_login_at" label="Last Login" />
                                                        <x-checkbox name="no_of_login" label="No. of Login" />
                                                        <x-checkbox name="admin_notes" label="Admin Notes" />
                                                        <x-checkbox name="last_updated_by" label="Last Updated By" />
                                                        <x-checkbox name="last_updated_at" label="Last Updated Date" />
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="group-header">
                                                        <h6>Email Notifications</h6>
                                                        <label for="select_all_plan">
                                                            <input type="checkbox" class="form-check-input group-select"
                                                                data-group="admin-info-email">
                                                            Check All</label>
                                                    </div>
                                                    <div class="admin-info-email">
                                                        {{-- <x-checkbox name="num_logins" label="Number of Logins" /> --}}
                                                        <x-checkbox name="notified_30days_at"
                                                            label="30-Day Notification" />
                                                        <x-checkbox name="notified_7days_at" label="7-Day Notification" />
                                                        <x-checkbox name="notified_grace_at"
                                                            label="Grace Period Notification" />

                                                    </div>
                                                </div>


                                            </div>
                                            <div class="row mt-4">
                                                <!-- User Defined Fields -->
                                                <div class="col-md-3">
                                                    <div class="group-header">
                                                        <h6>User Defined Fields</h6>

                                                    </div>
                                                    <x-checkbox name="company" label="Company Name" />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-success">Get Records</button>
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel & Close</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="modal fade" id="viewUserModal" tabindex="-1" aria-labelledby="viewUserModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h3 class="modal-title">Member User Details</h3>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <table class="table table-bordered">
                                            {{-- <tbody id="userDetailsBody">
                        <!-- Dynamic Data Injected by jQuery -->
                    </tbody> --}}
                                            <div id="userDetailsBody" class="container-fluid">
                                                <!-- Dynamic content injected by JS -->
                                            </div>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h3 class="modal-title">Membership Edit</h3>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <table class="table table-bordered">

                                            <div id="editDetailsBody" class="container-fluid">
                                                <form id="editMembershipForm">
                                                    @csrf
                                                    <input type="hidden" name="id" id="edit_membership_id">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Membership Number</label>
                                                        <input type="text" class="form-control" id="membership_number"
                                                            name="membership_number">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Membership Plan</label>
                                                        <select class="form-select" id="membership_plan_id"
                                                            name="membership_plan_id">
                                                            <!-- options JS se aayenge -->
                                                        </select>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Joining Date</label>
                                                        <input type="date" class="form-control datepicker"
                                                            id="joining_date" name="joining_date" autocomplete="off">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Start Date</label>
                                                        <input type="date" class="form-control datepicker"
                                                            id="edit_start_date_picker" name="start_date"
                                                            autocomplete="off">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">End Date</label>
                                                        <input type="date" class="form-control datepicker"
                                                            id="end_date" name="end_date" autocomplete="off">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Grace End Date</label>
                                                        <input type="date" class="form-control datepicker"
                                                            id="grace_end_date" name="grace_end_date" autocomplete="off">
                                                    </div>



                                                    <div class="text-end">
                                                        <button type="submit" class="btn btn-primary">
                                                            Update Membership
                                                        </button>
                                                    </div>
                                                </form>

                                            </div>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Add Notes Modal  -->
                        <div class="modal fade" id="adminNotesModal" tabindex="-1"
                            aria-labelledby="adminNotesModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <form id="adminNotesForm">
                                    @csrf
                                    <input type="hidden" name="id" id="note_user_id">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="adminNotesModalLabel">Add / View Admin Notes</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <textarea name="admin_notes" id="admin_notes" class="form-control" rows="5"
                                                placeholder="Write your notes here..."></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Save Notes</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        {{-- Deceased --}}
                        <div class="modal fade" id="updateDeceased" tabindex="-1" aria-labelledby="updateDeceasedLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <form id="updateDeceasedForm">
                                    @csrf
                                    <input type="hidden" name="id" id="member_user_id_for_deceased">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="updateDeceasedLabel">Deceased Update</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <!-- Start Date -->
                                            <div class="mb-3">
                                                <label class="form-label d-block">Is the member deceased?</label>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="is_deceased"
                                                        id="deceasedYes" value="1">
                                                    <label class="form-check-label" for="deceasedYes">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="is_deceased"
                                                        id="deceasedNo" value="0" checked>
                                                    <label class="form-check-label" for="deceasedNo">No</label>
                                                </div>
                                            </div>


                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                            </div>
                                        </div>
                                </form>
                            </div>
                        </div>

                        {{-- Renewal Date Update --}}







                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="updateRenewalDate" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="renewalDateForm">
                @csrf
                <input type="hidden" name="id" id="member_user_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateRenewalDateLabel">Update Renewal Date</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <!-- Start Date -->
                        <div class="mb-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" name="start_date" id="start_date" disabled>
                        </div>

                        <!-- End Date -->
                        <div class="mb-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" class="form-control" name="end_date" id="end_date_view" disabled>
                        </div>

                        <!-- Renewal Date -->
                        <div class="mb-3">
                            <label for="renewal_date" class="form-label">Renewal Date</label>
                            <input type="text" class="form-control" name="renewal_date" id="renewal_date_update"
                                placeholder="MM-DD-YYYY" autocomplete="off">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="addMemberModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Member User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @include('admin.enquiry.addMemberUser') {{-- yaha aapka create form include kar sakte ho --}}
                </div>
            </div>
        </div>
    </div>
    @include('admin.enquiry.renewModal')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr(".datepicker", {
                dateFormat: "m-d-Y",
                allowInput: true,
                monthSelectorType: "dropdown",
                yearSelectorType: "dropdown",
                appendTo: document.body,
                disableMobile: true
            });
        });
    </script>
    <script>
        function confirmDelete(form_id) {
            Swal.fire({
                title: 'Are you sure to delete this data?',
                text: 'All related data to this will be deleted',
                showCancelButton: true,
                confirmButtonColor: '#377dff',
                cancelButtonColor: 'secondary',
                confirmButtonText: 'Yes, Go Ahead!'
            }).then((result) => {
                if (result.value) {
                    $('#delete_form_' + form_id).submit()
                }
            })
            return false;
        }
    </script>
    <script>
        function formatDateUS(dateStr) {
            if (!dateStr) return ' ';
            const date = new Date(dateStr);
            if (isNaN(date)) return '';
            const mm = String(date.getMonth() + 1).padStart(2, '0');
            const dd = String(date.getDate()).padStart(2, '0');
            const yyyy = String(date.getFullYear());
            return `${mm}-${dd}-${yyyy}`;
        }

        function getPlanStatusBadge(plan, endDateStr, graceEndDateStr) {
            const today = new Date();
            today.setHours(0, 0, 0, 0); // ✅ Normalize time to midnight like Carbon::today()

            const endDate = endDateStr ? new Date(endDateStr) : null;
            let graceEndDate = graceEndDateStr ? new Date(graceEndDateStr) : null;

            if (!graceEndDate && endDate) {
                graceEndDate = new Date(endDate);
                graceEndDate.setDate(graceEndDate.getDate() + 30);
            }

            if (plan?.is_lifetime) {
                return `<span class="badge bg-info" style="color: #fff;">Lifetime</span>`;
            }

            if (endDate && endDate >= today) {
                return `<span class="badge bg-success">Active</span>`;
            } else if (endDate && endDate < today && graceEndDate && graceEndDate >= today) {
                return `<span class="badge" style="background-color: #6f42c1; color: #fff;">Grace</span>`;
            } else {
                return `<span class="badge bg-danger">Expired</span>`;
            }
        }

        function showEmailDate(date) {
            return date ? formatDateUS(date) : 'Not Sent';
        }

        function getPlanStatusBadge_old(plan, endDateStr, graceEndDateStr) {
            const today = new Date();
            const endDate = endDateStr ? new Date(endDateStr) : null;
            let graceEndDate = graceEndDateStr ? new Date(graceEndDateStr) : null;

            if (!graceEndDate && endDate) {
                graceEndDate = new Date(endDate);
                graceEndDate.setDate(graceEndDate.getDate() + 30);
            }

            if (plan?.is_lifetime) {
                return `<span class="badge bg-info" style="color: #fff;">Lifetime</span>`;
            }

            if (endDate && endDate >= today) {
                return `<span class="badge bg-success">Active</span>`;
            } else if (endDate && endDate < today && graceEndDate && graceEndDate >= today) {
                return `<span class="badge" style="background-color: #6f42c1; color: #fff;">Grace</span>`;
            } else {
                return `<span class="badge bg-danger">Expired</span>`;
            }

        }
        $(document).on('click', '.view-user', function() {
            var userId = $(this).data('id');
            $("#member_user_id").val(userId);
            $("#member_user_id_for_deceased").val(userId);
            $.ajax({
                url: '/admin/user-membership/view/' + userId,
                method: 'GET',
                success: function(res) {
                    if (res.status) {
                        let user = res.data.user;
                        let plan = res.data.plan;

                        if (res.data.is_deceased == 1) {
                            $('#deceasedYes').prop('checked', true);
                        } else {
                            $('#deceasedNo').prop('checked', true);
                        }

                        $('#start_date').val(formatDateToUSA(res.data.start_date ?? ''));
                        $('#end_date').val(formatDateToUSA(res.data.end_date ?? ''));
                        $('#end_date_view').val(formatDateToUSA(res.data.end_date ?? ''));
                        $('#renewal_date_update').val(formatDateToUSA(res.data.renewal_date ?? ''));

                        let paymentHistories = res.data.payment_histories || [];
                        // let gateway = paymentHistories.length > 0 ? paymentHistories[0].payment_gateway : '';
                        let gateway = paymentHistories.length > 0 ?
                            paymentHistories[paymentHistories.length - 1].payment_gateway :
                            '';

                        let html = `
                   <div class="row fs-5">
                        <!-- Column 1: Basic Info -->
                        <div class="col-md-4 mb-3">
                            <h6 class="text-primary fs-4">👤 Basic Info</h6>
                            <p><strong>Prefix:</strong> ${user.prefix ?? ''}</p>
                            <p><strong>First Name:</strong> ${user.first_name ?? ''}</p>
                            <p><strong>Preferred Name:</strong> ${user.preferred_name ?? ''}</p>
                            <p><strong>Middle:</strong> ${user.middle ?? ''}</p>
                            <p><strong>Maiden Name:</strong> ${user.maiden_name ?? ''}</p>
                            <p><strong>Use Maiden:</strong> ${user.use_maiden ?? ''}</p>
                            <p><strong>Last Name:</strong> ${user.last_name ?? ''}</p>
                            <p><strong>Suffix:</strong> ${user.suffix ?  `${user.suffix}`:'' }</p>
                           <p><strong>DOB:</strong> 
                            ${user.dob && user.dobMonth && user.dobYear 
                                ? `${user.dobMonth}-${user.dob}-${user.dobYear}` 
                                : ''}
                            </p>
                            <p><strong>Username:</strong> ${user.username}</p>
                        </div>
                        
                        <!-- Column 2: Contact Info -->
                        <div class="col-md-4 mb-3">
                            <h6 class="text-info fs-4">🏠 Main Contact Information</h6>
                            <p><strong>Address:</strong> ${user.address ?? ''}</p>
                            <p><strong>Address2:</strong> ${user.address2 ?? ''}</p>
                            <p><strong>Country:</strong> ${user.country ?? ''}</p>
                            <p><strong>State:</strong> ${user.state ?? ''}</p>
                            <p><strong>City:</strong> ${user.city ?? ''}</p>
                            <p><strong>Postal Code:</strong> ${user.postal_code ?? ''}</p>
                            <p><strong>Phone:</strong> ${user.mobile_number ?? ''}</p>
                            <p><strong>Cell Phone:</strong> ${user.cell_phone ?? ''}</p>
                            <p><strong>Int Phone:</strong> ${user.int_phone ?? ''}</p>
                            <p><strong>Email:</strong> ${user.email}</p>
                            
                        </div>

                        <!-- Column 3: Company & Plan Info -->
                        <div class="col-md-4 mb-3">
                            

                            <h6 class="text-success fs-4 mt-4">📅 Plan Details</h6>
                            <p><strong>Membership Number:</strong> ${res.data.membership_number ?? ''}</p>
                            <p><strong>Joining Date:</strong> ${formatDateUS(res.data.joining_date ?? res.data.created_at)}</p>
                            <p><strong>Plan Name:</strong> ${plan.name} ${gateway === 'comp' ? '- Comp' : ''}</p>
                            <p><strong>Start Date:</strong> ${formatDateUS(res.data.start_date)}</p>
                            ${plan?.is_lifetime ? '' : `<p><strong>Expire Date:</strong> ${formatDateUS(res.data.end_date)}</p>`}
                            <p><strong>Renewal Date:</strong> ${formatDateUS(res.data.renewal_date ?? '')}</p>
                            <p><strong>Status:</strong> ${getPlanStatusBadge(res.data.plan, res.data.end_date, res.data.grace_end_date)}</p>
                            <p><strong>Deceased:</strong> ${res.data.is_deceased == 1 ? 'Yes' : 'No'}</p>
                            <p><strong>Primary Member:</strong> ${
                            user.parent_user
                                ? `${user.parent_user.prefix ?? ' '} ${user.parent_user.first_name ?? ''} ${user.parent_user.last_name ?? ''}`
                                : 'Self'
                            }</p>
							
                        </div>
                        
                         <div class="col-md-4 mb-3">
                            <h6 class="text-warning fs-4"> Membership Update Info</h6>
                            
                            <p><strong>Last Update Renewal Date:</strong> ${res.data.last_update_renewal_date ?? ''}</p>
                            <p><strong>Last Update Notes:</strong> ${user.last_update_notes ?? ''}</p>
                            <p><strong>Last Update Renew Membership:</strong> ${res.data.last_update_renew_membership ?? ''}</p>
                            <p><strong>Last Update Membership:</strong> ${res.data.last_update_membership ?? ''}</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <h6 class="text-warning fs-4">🏢 Company Info</h6>
                            <p><strong>Company:</strong> ${user.company ?? ''}</p>
                            <p><strong>Website:</strong> ${user.website ?? ''}</p>
                        </div>
                        ${plan?.is_lifetime
    ? ''
    : `
                       <div class="col-md-4 mb-3">
                            <h6 class="text-dark fs-4">
                                <i class="fa fa-envelope text-primary me-2"></i>
                                Email Notifications
                            </h6>

                            <p>
                                <strong>30-Days Notification:</strong>
                                ${showEmailDate(res.data.notified_30days_at)}
                            </p>

                            <p>
                                <strong>7-Days Notification:</strong>
                                ${showEmailDate(res.data.notified_7days_at)}
                            </p>

                            <p>
                                <strong>Grace Period Notification:</strong>
                                ${showEmailDate(res.data.notified_grace_at)}
                            </p>
                        </div>
 `
}
 <div class="col-md-4 mb-3">
                    <h6 class="text-warning fs-4">👤 Admin Info</h6>
                    <p><strong>Last Updated By:</strong> ${user.last_update ?? ''}</p>
                    <p><strong>Password Updated By:</strong> ${user.last_update_password ?? ''}</p>
                </div>
                        </div>

              
                `;
                        $('#userDetailsBody').html(html);
                        // var drawer = new bootstrap.Offcanvas(document.getElementById('viewUserModal'));
                        // drawer.show();
                    }
                },
                error: function() {
                    $('#userDetailsBody').html('<p class="text-danger">Failed to load user data.</p>');
                }
            });
        });
    </script>
    <script>
        function toggleDaysInput() {
            const status = document.querySelector('select[name="status"]').value;
            const daysInputWrapper = document.getElementById('days_input_wrapper');

            if (status === 'new_number_days') {
                daysInputWrapper.style.display = 'block';
            } else {
                daysInputWrapper.style.display = 'none';
            }
        }

        // Call on load
        document.addEventListener('DOMContentLoaded', toggleDaysInput);

        // Attach to change event
        document.querySelector('select[name="status"]').addEventListener('change', toggleDaysInput);
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelect = document.querySelector('select[name="status"]');
            const daysWrapper = document.getElementById('days_input_wrapper');

            function toggleDaysInput() {
                const status = statusSelect.value;
                if (status === 'new_number_days' || status === 'renewed_number_days') {
                    daysWrapper.style.display = 'block';
                } else {
                    daysWrapper.style.display = 'none';
                }
            }

            statusSelect.addEventListener('change', toggleDaysInput);
            toggleDaysInput(); // initialize on page load
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelect = document.querySelector('select[name="status"]');
            const daysWrapper = document.getElementById('days_input_wrapper');
            const dateWrapper = document.getElementById('selected_date_wrapper');

            function toggleInputs() {
                const status = statusSelect.value;
                daysWrapper.style.display = (status === 'new_number_days' || status === 'renewed_number_days') ?
                    'block' : 'none';
                dateWrapper.style.display = (status === 'renewed_selected_date') ? 'block' : 'none';
            }

            statusSelect.addEventListener('change', toggleInputs);
            toggleInputs(); // run on page load
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#selectedDateInput", {
            dateFormat: "m/d/y", // MM/DD/YY format
        });
    </script>

    <script>
        function viewUser(id) {
            alert(id);
            $.ajax({
                url: "{{ url('/admin/user-membership/view/') }}/" + id,
                method: 'GET',
                success: function(user) {
                    let user = res.data.user;
                    let plan = res.data.plan;
                    let html = `
                     <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6 class="text-primary">👤 Basic Info</h6>
                            <p><strong>Prefix:</strong> ${user.prefix ?? ''}</p>
                            <p><strong>Fisrt Name:</strong> ${user.first_name ?? ''}</p>
                            <p><strong>Preferred Name:</strong> ${user.preferred_name ?? ''}</p>
                            <p><strong>Middle:</strong> ${user.middle ?? ''}</p>
                            <p><strong>Maiden Name:</strong> ${user.maiden_name ?? ''}</p>
                            <p><strong>Use Maiden:</strong> ${user.use_maiden ?? ''}</p>
                            <p><strong>Last Name:</strong> ${user.last_name ?? ''}</p>
                            <p><strong>Suffix:</strong> ${user.suffix}</p>
                            <p><strong>DOB:</strong> ${user.dobMonth+'-'+user.dob+'-'+user.dobYear ?? ''}</p>
                            <p><strong>Username:</strong> ${user.username}</p>
                            
                            
                        </div>

                       

                        <div class="col-md-6 mb-3">
                            <h6 class="text-info">🏠 Main Contact Information</h6>
                            <p><strong>Address:</strong> ${user.address ?? ''}</p>
                            <p><strong>Address2:</strong>  ${user.address2 ?? ''}</p>
                            <p><strong>Country:</strong> ${user.country ?? ''}</p>
                            <p><strong>State:</strong> ${user.state ?? ''}</p>
                            <p><strong>City:</strong> ${user.city ?? ''}</p>
                            <p><strong>Postal Code:</strong> ${user.postal_code ?? ''}</p>
                            <p><strong>Phone:</strong> ${user.mobile_number ?? ''}</p>
                            <p><strong>Phone:</strong> ${user.cell_phone ?? ''}</p>
                            <p><strong>Email:</strong> ${user.email}</p>
                            <p><strong>Website:</strong> ${user.website ?? ''}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <h6 class="text-warning">🏢 Company Info</h6>
                            <p><strong>Company:</strong> ${user.company ?? ''}</p>
                            
                        </div>

                        <div class="col-md-6 mb-3">
                            <h6 class="text-success">📅 Plan Date</h6>
                            <p><strong>Start Date:</strong> ${formatDateUS(res.data.start_date)}</p>
                            <p><strong>Expire Date:</strong> ${formatDateUS(res.data.end_date)}</p>
                        </div>

                        
                    </div>
                `;
                    $('#userDetailsBody').html(html);
                },
                error: function() {
                    $('#userDetailsBody').html('<tr><td colspan="2">Failed to load data.</td></tr>');
                }
            });
        }
    </script>
    <script>
        $(document).on("click", ".add-notes", function() {
            let id = $(this).data("id");
            $("#note_user_id").val(id);

            // Get existing note
            $.get("{{ route('admin.customer') }}/" + id + "/note", function(res) {
                $("#admin_notes").val(res.admin_notes || '');
            });
        });

        $("#adminNotesForm").on("submit", function(e) {
            e.preventDefault();
            let $btn = $("#adminNotesForm button[type='submit']");
            let originalText = $btn.text();

            // Disable button and change text
            $btn.prop("disabled", true).text("Saving...");
            $.ajax({
                url: "{{ route('admin.customer') }}/save-note",
                method: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: res.message,
                        showConfirmButton: false,
                        timer: 3000
                    });
                    $("#adminNotesModal").modal('hide');

                    // Page refresh after 3 seconds
                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Something went wrong while saving the note!',
                    });
                    $btn.prop("disabled", false).text(originalText);
                }
            });
        });
        // 
        $("#updateDeceasedForm").on("submit", function(e) {
            e.preventDefault();
            let $btn = $("#updateDeceasedForm button[type='submit']");
            let originalText = $btn.text();

            // Disable button and change text
            $btn.prop("disabled", true).text("Saving...");
            $.ajax({
                url: "{{ route('admin.customer') }}/update-deceased",
                method: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: res.message,
                        showConfirmButton: false,
                        timer: 3000
                    });
                    $("#adminNotesModal").modal('hide');

                    // Page refresh after 3 seconds
                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Something went wrong while saving the note!',
                    });
                    $btn.prop("disabled", false).text(originalText);
                }
            });
        });


        $("#renewalDateForm").on("submit", function(e) {
            e.preventDefault();
            let $btn = $("#renewalDateForm button[type='submit']");
            let originalText = $btn.text();

            // Disable button and change text
            $btn.prop("disabled", true).text("Saving...");
            $.ajax({
                url: "{{ route('admin.customer') }}/update-renewal-date",
                method: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: res.message,
                        showConfirmButton: false,
                        timer: 3000
                    });
                    $("#adminNotesModal").modal('hide');

                    // Page refresh after 3 seconds
                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Something went wrong while saving the note!',
                    });
                    $btn.prop("disabled", false).text(originalText);
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {

            // Date format MM-DD-YYYY -> convert to YYYY-MM-DD before submit
            $('input[type="date"]').attr("type", "text").attr("placeholder", "MM-DD-YYYY");

            $('#addMembershipForm').on('submit', function(e) {
                e.preventDefault();

                let $btn = $(this).find('button[type="submit"]');
                let originalBtnText = $btn.html();
                $btn.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...'
                    );
                let formData = $(this).serializeArray();

                // Convert date fields MM-DD-YYYY -> YYYY-MM-DD
                formData = formData.map(function(field) {
                    if (field.name === "start_date" || field.name === "end_date" || field.name ===
                        "paid_at") {
                        if (field.value) {
                            let parts = field.value.split("-");
                            if (parts.length === 3) {
                                // assume MM-DD-YYYY entered
                                field.value = parts[2] + "-" + parts[0] + "-" + parts[1];
                            }
                        }
                    }
                    return field;
                });

                $.ajax({
                    url: "{{ route('admin.membership-user.store') }}",
                    method: "POST",
                    data: $.param(formData),
                    success: function(res) {
                        if (res.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: res.message,
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: res.message
                            });
                            $btn.prop('disabled', false).html(originalBtnText);
                        }
                    },
                    error: function(xhr) {
                        let response = xhr.responseJSON;

                        if (xhr.status === 422 && response.errors) {
                            let messages = Object.values(response.errors).flat().join('<br>');

                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                html: messages
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Something went wrong!',
                                text: 'Please try again later.'
                            });
                        }

                        $btn.prop('disabled', false).html(originalBtnText);
                    }
                });
            });

            // Dynamic Payment Fields
            $('#payment_gateway').on('change', function() {
                let gateway = $(this).val();
                $('.payment-field').addClass('d-none'); // hide all

                if (gateway === 'card') {
                    $('#card_number_field').removeClass('d-none');
                    $('#card_amount_field').removeClass('d-none');

                    $('#div_toward_donation').show();
                    $('#div_toward_event').show();
                    $('#div_toward_store').show();
                    $('#div_miscellaneous').show();
                } else if (gateway === 'check') {
                    $('#check_number_field').removeClass('d-none');
                    $('#check_date_field').removeClass('d-none');
                    $('#check_amount_field').removeClass('d-none');
                    $('#cash_amount_field').addClass('d-none');

                    $('#div_toward_donation').show();
                    $('#div_toward_event').show();
                    $('#div_toward_store').show();
                    $('#div_miscellaneous').show();
                } else if (gateway === 'cash') {
                    $('#cash_amount_field').removeClass('d-none');

                    $('#div_toward_donation').show();
                    $('#div_toward_event').show();
                    $('#div_toward_store').show();
                    $('#div_miscellaneous').show();
                } else if (gateway === 'comp') {
                    $('#div_toward_donation').hide();
                    $('#div_toward_event').hide();
                    $('#div_toward_store').hide();
                    $('#div_miscellaneous').hide();
                } else {
                    $('#transaction_id_field').removeClass('d-none');
                }
            });



            $('#r_payment_gateway').on('change', function() {
                let gateway = $(this).val();
                // alert(gateway);  
                $('.payment-field').addClass('d-none'); // hide all

                if (gateway === 'card') {
                    $('#r_card_number_field').removeClass('d-none');
                    $('#r_card_amount_field').removeClass('d-none');

                    $('#r_toward_donation').show();
                    $('#r_toward_event').show();
                    $('#r_toward_store').show();
                    $('#r_miscellaneous').show();

                } else if (gateway === 'check') {
                    $('#r_check_number_field').removeClass('d-none');
                    $('#r_check_date_field').removeClass('d-none');
                    $('#r_check_amount_field').removeClass('d-none');
                    $('#r_cash_amount_field').addClass('d-none');

                    $('#r_toward_donation').show();
                    $('#r_toward_event').show();
                    $('#r_toward_store').show();
                    $('#r_miscellaneous').show();

                } else if (gateway === 'cash') {
                    // cash selected -> no extra field
                    $('#r_cash_amount_field').removeClass('d-none');
                    $('#r_cash_amount_field').show();

                    $('#r_toward_donation').show();
                    $('#r_toward_event').show();
                    $('#r_toward_store').show();
                    $('#r_miscellaneous').show();

                } else if (gateway === 'comp') {
                    $('#r_toward_donation').hide();
                    $('#r_toward_event').hide();
                    $('#r_toward_store').hide();
                    $('#r_miscellaneous').hide();
                } else {
                    $('#transaction_id_field').removeClass('d-none');
                }
            });

        });
    </script>

    {{-- <script>
    
    $('#addMembershipForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('admin.membership-user.store') }}",
            method: "POST",
            data: $(this).serialize(),
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                    location.reload();
                } else {
                    alert("Error: " + res.message);
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    // Laravel se aaya message show karo
                    let res = xhr.responseJSON;
                    alert(res.message);
                } else {
                    alert("Something went wrong");
                }
            }
        });
    });
</script> --}}
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script>
        $('#start_date_picker').datepicker({
            format: "mm-dd-yyyy",
            autoclose: true,
            todayHighlight: true
        }).on('changeDate', function(e) {
            var startDate = e.date;

            // 1 year add
            var nextYear = new Date(startDate);
            nextYear.setFullYear(nextYear.getFullYear() + 1);

            // End date ka min date set karo
            $('#end_date_picker').datepicker('setStartDate', nextYear);

            // End date ka value bhi set karo
            $('#end_date_picker').datepicker('setDate', nextYear);
        });

        $('#end_date_picker').datepicker({
            format: "mm-dd-yyyy",
            autoclose: true,
            todayHighlight: true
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

        $('#r_check_date').datepicker({
            format: "mm-dd-yyyy",
            autoclose: true,
            todayHighlight: true
        });



        // $('#renew_start_date').datepicker({
        //     format: "mm-dd-yyyy",
        //     autoclose: true,
        //     todayHighlight: true
        // });



        // $('#renew_end_date').datepicker({
        //     format: "mm-dd-yyyy",
        //     autoclose: true,
        //     todayHighlight: true
        // });

        // $('#renew_paid_at').datepicker({
        //     format: "mm-dd-yyyy",
        //     autoclose: true,
        //     todayHighlight: true
        // });

        let oldVal = $('#renewal_date_update').val();

        $('#renewal_date_update').datepicker({
            format: "mm-dd-yyyy",
            autoclose: true,
            todayHighlight: true,
            forceParse: false
        }).on('hide', function(e) {
            if (!$(this).val()) {
                $(this).val(oldVal);
            }
        }).on('show', function(e) {
            oldVal = $(this).val();
        });
    </script>
    {{-- <script>
    $(document).on('click', '.renew-membership', function() {
    let id = $(this).data('id');
    $('#renew_membership_id').val(id);
});

$('#adminRenewForm').submit(function(e) {
    e.preventDefault();
    let formData = $(this).serialize();
    let id = $('#renew_membership_id').val();

    $.ajax({
        url: '/admin/membership-user/renew',
        type: 'POST',
        data: formData,
        success: function(res) {
            if(res.success) {
                alert(res.message);
                location.reload();
            } else {
                alert(res.message);
            }
        }
    });
});
</script> --}}

    <script>
        function formatDateToUSA(dateString) {
            if (!dateString) return '';
            let date = new Date(dateString);
            let month = ("0" + (date.getMonth() + 1)).slice(-2); // MM
            let day = ("0" + date.getDate()).slice(-2); // DD
            let year = date.getFullYear(); // YYYY
            return month + "-" + day + "-" + year; // MM-DD-YYYY
        }
        $(document).on('click', '.renew-membership', function() {
            var membershipId = $(this).data('id');

            $.ajax({
                url: "{{ route('admin.user-membership.renew-view', ':id') }}".replace(':id',
                membershipId), // 👈 new route banani hogi
                method: 'GET',
                success: function(res) {
                    if (res.status) {
                        let membership = res.data;
                        let user = membership.user;
                        let plan = membership.plan;

                        // Hidden inputs
                        $('#renew_user_id').val(user.id);
                        $('#renew_membership_id').val(membership.id);
                        $('#renew_membership_number').text('#' + membership.membership_number);

                        // Readonly fields
                        // let fullName = user.first_name + (user.last_name ? ' ' + user.last_name : '');
                        $('#renew_user_name').val(user.first_name + ' ' + user.last_name);
                        $('#renew_user_email').val(user.email);
                        $('#renew_plan_name').val(plan.name);
                        $('#renew_plan_id').val(plan.id);
                        $('#temp_renew_plan_id').val(plan.id);


                        $('#renew_start_date').val(formatDateToUSA(membership.start_date));
                        $('#renew_end_date').val(formatDateToUSA(membership.end_date));
                        // $('#renew_grace_end_date').val(formatDateToUSA(membership.grace_end_date));

                        // Default amount
                        $('#temp_renew_amount').val(plan.monthly_price);
                        $('#plan_price').val(plan.monthly_price);
                        $('#plan_pricer').val(plan.monthly_price);
                    }
                },
                error: function() {
                    alert('❌ Failed to load membership details.');
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {

            // Toggle plan input / dropdown
            $('#changePlanCheck').change(function() {
                if ($(this).is(':checked')) {
                    $('#planReadonlyDiv').hide();
                    $('#planSelectDiv').show();
                    // Reset hidden input if user will select new plan
                    $('#renew_plan_id').val('');
                    $('#plan_price').val('');
                } else {
                    $('#planReadonlyDiv').show();
                    $('#planSelectDiv').hide();
                    $('#renew_plan_select').val('');
                    // Set hidden input to current plan
                    $('#renew_plan_id').val($('#temp_renew_plan_id').val());
                    $('#plan_price').val($('#temp_renew_amount').val());
                    $('#plan_pricer').val($('#temp_renew_amount').val());
                }
            });

            // Update hidden input when dropdown changes
            $('#renew_plan_select').change(function() {
                // $('#renew_plan_id').val($(this).val());
            });

            // When modal opens, set hidden input to current plan
            $('#renewMembershipModal').on('show.bs.modal', function() {
                let currentPlanId = $('#renew_plan_select').val() || $('#renew_plan_name').data('plan-id');
                $('#renew_plan_id').val(currentPlanId);
            });

        });


        // $('#renewMembershipForm').on('submit', function(e) {
        //     // Loader show
        //     $('#renewLoader').removeClass('d-none');
        //     $('#renewBtnText').text('Processing...');

        //     // Disable button to prevent double submission
        //     $('#renewSubmitBtn').attr('disabled', true);


        // });
    </script>

    <script>
        $(document).ready(function() {
            $('#renewMembershipForm').on('submit', function(e) {
                e.preventDefault();

                let form = $(this);
                let url = "{{ route('admin.memberships.renew') }}"; // controller ka route
                let formData = form.serialize(); // sab input fields collect karega

                // Button disable + loader show
                $('#renewSubmitBtn').prop('disabled', true);
                $('#renewLoader').removeClass('d-none');
                $('#renewBtnText').text('Processing...');

                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });;

                            $('#renewMembershipModal').modal('hide');
                            form[0].reset();
                            // $('#usersTable').DataTable().ajax.reload();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message || "Something went wrong!"
                            });
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            let errorText = "";
                            $.each(errors, function(key, value) {
                                errorText += value[0] + "<br>";
                            });

                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                html: errorText
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: "Please try again later."
                            });
                        }
                    },
                    complete: function() {
                        // Reset button state
                        $('#renewSubmitBtn').prop('disabled', false);
                        $('#renewLoader').addClass('d-none');
                        $('#renewBtnText').text('Renew');
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.planDetail').change(function() {
                let plan_id = $(this).val() || 0;

                $.ajax({
                    url: '/admin/plan/' + plan_id + '/details',
                    method: 'GET',
                    dataType: "json",
                    success: function(plan) {

                        if (plan.price) {
                            $('input[name="amount"]').val(plan.price);
                            $('#plan_price').val(plan.price);

                            $('input[name="amountr"]').val(plan.price);
                            $('#plan_pricer').val(plan.price);
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Failed to fetch plan details.', 'error');
                    }
                });

            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#membership_plan_id').change(function() {
                var selected = $(this).find(':selected');
                var isLifetime = selected.data('is-lifetime');
                let plan_id = $(this).val();

                console.log(selected);

                if (isLifetime == 1) {
                    $('#end_date_div').hide(); // Hide end date for Life plan
                    $('#end_date').val(''); // Clear the input
                } else {
                    $('#end_date_div').show(); // Show for other plans
                }
            });




            // Trigger change on page load if a value is already selected
            $('#membership_plan_id').trigger('change');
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
        function togglePassword(fieldId, btn) {
            let input = document.getElementById(fieldId);
            let icon = btn.querySelector("i");

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        }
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
        $(document).ready(function() {
            const paymentSelect = $('#payment_gateway');
            const amountInput = $('input[name="amount"]');
            const paidAtDiv = $('.paid_at_div');
            const paidAtInput = $('#paid_at');

            let originalAmount = amountInput.val();

            paymentSelect.on('change', function() {
                if ($(this).val() === 'comp') {
                    // Comp hone par
                    originalAmount = amountInput.val();
                    amountInput.val('');
                    amountInput.removeAttr('required');

                    paidAtInput.removeAttr('required');
                    paidAtDiv.hide(); // hide kar diya
                } else {
                    // Dusra option select hone par
                    if (amountInput.val() === '') {
                        amountInput.val(originalAmount);
                    }
                    amountInput.attr('required', 'required');

                    paidAtInput.attr('required', 'required');
                    paidAtDiv.show(); // wapas show
                }
            });
        });


        $(document).ready(function() {
            const paymentSelect = $('#r_payment_gateway');
            const amountInput = $('input[name="renew_amount"]');
            const paidAtDiv = $('#r_amount_paid_at_div');
            const paidAtInput = $('#r_paid_at_div');

            let originalAmount = amountInput.val();

            paymentSelect.on('change', function() {
                if ($(this).val() === 'comp') {
                    // Comp hone par
                    originalAmount = amountInput.val();
                    amountInput.val('');
                    amountInput.removeAttr('required');

                    paidAtInput.removeAttr('required');
                    paidAtDiv.hide();
                    $('#r_toward_donation').hide();
                    $('#r_toward_event').hide();
                    $('#r_toward_store').hide();
                    $('#r_miscellaneous').hide();
                    $('#r_cash_amount_field').hide();
                } else {
                    // Dusra option select hone par
                    if (amountInput.val() === '') {
                        amountInput.val(originalAmount);
                    }
                    amountInput.attr('required', 'required');

                    paidAtInput.attr('required', 'required');
                    paidAtDiv.show(); // wapas show
                }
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
                    $('#password_div').hide();
                    // $('#new_user').hide();
                    // $('#old_user').show();

                    $('input[name="new_user_postal_code"]').prop('required', false);
                    $('input[name="postal_code"]').prop('required', true);
                    // $('#old_user').show().find('[name="postal_code"]').attr('required', false);
                    // $('#new_user').hide().find('[name="postal_code"]').attr('required', false);
                    // $('#newUserFields').hide();
                    } else {
                        $('#existingUserSection').hide();
                        $('#old_user').hide();
                        $('#new_user').show();

                        // $('#new_user').show().find('[name="postal_code"]').attr('required', true);
                        // $('#old_user').hide().find('[name="postal_code"]').prop('required', false);
                        // $('#newUserFields').show();
                        $('input[name="new_user_postal_code"]').prop('required', true);
                        $('input[name="postal_code"]').prop('required', false);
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
                dropdownParent: $('#addMemberModal')
            });


        });
    </script>
    <script>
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
                        $('input[name="mobile_number"]').val(user.mobile_number);
                        $('input[name="organization"]').val(user.company);
                        $('input[name="city"]').val(user.city);
                        $('input[name="state"]').val(user.state);
                        $('input[name="country"]').val(user.country);
                        $('input[name="postal_code"]').val(user.postal_code);
                        $('textarea[name="address"]').val(user.address);
                    },
                    error: function() {
                        Swal.fire('Error', 'Failed to fetch user details.', 'error');
                    }
                });
            });
        });
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/litepicker/dist/css/litepicker.css" />
    <script src="https://cdn.jsdelivr.net/npm/litepicker/dist/litepicker.js"></script>
    <script>
        // Initialize From Date Picker
        const startPicker = new Litepicker({
            element: document.getElementById('joining_date_from'),
            format: 'MM-DD-YYYY',
            dropdowns: {
                months: true,
                years: true
            },
            setup: (picker) => {
                picker.on('selected', (date) => {
                    // जब from date बदले, to date picker को minDate सेट कर दो
                    endPicker.setOptions({
                        minDate: date.clone()
                    });
                });
            }
        });


        const endPicker = new Litepicker({
            element: document.getElementById('joining_date_to'),
            format: 'MM-DD-YYYY',
            dropdowns: {
                months: true,
                years: true
            },

            minDate: document.getElementById('joining_date_from').value ?
                new Date(document.getElementById('joining_date_from').value) :
                null
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // jab koi 'Select All' checkbox click ho
            document.querySelectorAll('.group-select').forEach(function(selectAll) {
                selectAll.addEventListener('change', function() {
                    const groupClass = this.getAttribute('data-group');
                    const checkboxes = document.querySelectorAll('.' + groupClass +
                        ' input[type="checkbox"]');
                    checkboxes.forEach(cb => cb.checked = this.checked);
                });
            });
        });
    </script>
    <script>
        function editMembership(id) {
            $.ajax({
                url: "{{ route('admin.membership.edit', ':id') }}".replace(':id', id),
                type: 'GET',
                success: function(res) {

                    if (!res.status) {
                        alert(res.message);
                        return;
                    }

                    const membership = res.membership;

                    // Hidden ID
                    $('#edit_membership_id').val(membership.id);

                    // Membership number
                    $('#membership_number').val(membership.membership_number ?? '');

                    // Dates (YYYY-MM-DD format required) 
                    $('#joining_date').val(formatDateUS(membership.joining_date)?.split(' ')[0] ?? '');
                    $('#edit_start_date_picker').val(formatDateUS(membership.start_date)?.split(' ')[0] ?? '');
                    $('#end_date').val(formatDateUS(membership.end_date)?.split(' ')[0] ?? '');
                    $('#grace_end_date').val(formatDateUS(membership.grace_end_date)?.split(' ')[0] ?? '');

                    // Deceased
                    $('#is_deceased').val(membership.is_deceased ?? 0);

                    // Plans dropdown
                    let options = '';
                    res.plans.forEach(plan => {
                        let selected = plan.id === membership.membership_plan_id ? 'selected' : '';
                        options += `<option value="${plan.id}" ${selected}>${plan.name}</option>`;
                    });
                    $('#membership_plan_id').html(options);

                    // Show modal
                    $('#editUserModal').modal('show');
                }
            });
        }
    </script>

    <script>
        $('#editMembershipForm').on('submit', function(e) {
            e.preventDefault();
            let form = document.getElementById('editMembershipForm');
            let formData = new FormData(form);
            $.ajax({
                url: "{{ route('admin.membership.update') }}",
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(res) {

                    if (res.status) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated!',
                            text: res.message,
                            confirmButtonText: 'OK'
                        }).then(() => {
                            $('#editUserModal').modal('hide');
                            location.reload(); // optional
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: res.message ?? 'Something went wrong'
                        });
                    }
                },
                error: function(xhr) {

                    let message = 'Something went wrong';

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: message
                    });
                }
            });
        });
    </script>
@endsection
