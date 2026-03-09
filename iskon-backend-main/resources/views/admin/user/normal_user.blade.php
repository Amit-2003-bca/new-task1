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




</style>
    <div class="d-flex flex-column flex-column-fluid">
        <div class="app-toolbar py-3 py-lg-6">
            <div class="app-container container-xxl d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                       Users List
                    </h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">
                           Users List
                        </li>
                    </ul>
                </div>
				
				<div class="d-flex gap-3 mb-4">
    
					{{-- <a href="{{ route('export') }}" class="btn btn-warning">Export</a> --}}
                    {{-- <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exportModal">
                      <i class="fas fa-file-export"></i>   Export
                    </button> --}}
					{{-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#importModal">
						<i class="fas fa-file-import"></i>  Import CSV
					</button> --}}
				</div>
                
            </div>
        </div>
        <div class="app-content flex-column-fluid">
            <div class="app-container container-xxl">
                @include('admin.layouts.alert_message')
                <div class="card">
                    <div class="card-body pt-0">
                         <form method="GET" action="{{ route('admin.getNormalUsers') }}" class="row mb-4 mt-4">
							<div class="col-md-3">
								<label>From Date:</label>
								<input type="date" name="from_date" class="form-control"  value="{{ request('from_date') }}" autocomplete="off">
							</div>
							<div class="col-md-3">
								<label>To Date:</label>
								<input type="date" name="to_date" class="form-control"  value="{{ request('to_date') }}" autocomplete="off">
							</div>
                            <div class="col-md-3">
                                <label>Search by Last Name or Email</label>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                class="form-control" placeholder="Search by Last Name or Email" >
                        </div>
							<div class="col-md-3 align-self-end">
								<button type="submit" class="btn text-white" style="background-color: #B84637"><i class="fas fa-search text-white"></i> Search</button>
								<a href="{{ route('admin.getNormalUsers') }}" class="btn btn-secondary"><i class="fas fa-undo"></i>Reset</a>
							</div>
						</form>
                        <div id="table">
                            <table id="" class="table table-hover table-bordered table-striped align-middle fs-6 gy-5" >
    <thead class="data_tables">
        <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0 data_tables">
            <th>No.</th>
            {{-- <th style="width:0">Image</th> --}}
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
           <th>Created Date</th>
           {{-- <th>User Type</th> --}}
            {{-- @canany(['users-edit', 'users-update-password', 'users-delete']) --}}
            <th class="text-center">Actions</th>
            {{-- @endcanany --}}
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
    <tbody>
        @foreach ($users as $key => $user)
        <tr>
            <td>{{$key+1}}</td>
            <td>
				
				{{ trim($user->full_name ?? '') }}
			</td>
            <td>{{$user->email}}</td>
            <td>{{$user->mobile_number}}</td>
          <td>{{ \Carbon\Carbon::parse($user->created_at)->format('d, F, Y') }}</td>
          {{-- <td>@if(optional($user->memberships->first()->plan ?? null)->name)
        <span class="badge bg-success">Member</span>
    @else
        <span class="badge bg-secondary">User</span>
    @endif</td> --}}
         {{--   <td>
			<button class="btn btn-sm btn-info" onclick="viewUser({{ $user->id }})" data-bs-toggle="modal" data-bs-target="#viewUserModal">
				View
			</button>
		</td>--}}
            
             @canany(['users-edit', 'users-update-password', 'users-delete'])
            <td class="text-center">
                <div class="dropdown">
                    <svg id="self_car_{{ $key }}" class="dropdown-toggle outline-none cursor-pointer"
                        width="30" height="30" viewBox="0 0 30 30" fill="none"
                        xmlns="http://www.w3.org/2000/svg" data-toggle="dropdown" aria-expanded="false"
                        aria-haspopup="true">
                        <circle cx="15" cy="15" r="14.5" fill="white" stroke="#E1E3EA" />
                        <path
                            d="M10.9993 13.6667C10.266 13.6667 9.66602 14.2667 9.66602 15C9.66602 15.7333 10.266 16.3333 10.9993 16.3333C11.7327 16.3333 12.3327 15.7333 12.3327 15C12.3327 14.2667 11.7327 13.6667 10.9993 13.6667ZM18.9993 13.6667C18.266 13.6667 17.666 14.2667 17.666 15C17.666 15.7333 18.266 16.3333 18.9993 16.3333C19.7327 16.3333 20.3327 15.7333 20.3327 15C20.3327 14.2667 19.7327 13.6667 18.9993 13.6667ZM14.9993 13.6667C14.266 13.6667 13.666 14.2667 13.666 15C13.666 15.7333 14.266 16.3333 14.9993 16.3333C15.7327 16.3333 16.3327 15.7333 16.3327 15C16.3327 14.2667 15.7327 13.6667 14.9993 13.6667Z"
                            fill="#5E6278" />
                    </svg>

                    <div class="dropdown-more-details menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4 mt-10 new-dp1 dropdown-menu"
                        id="sey_{{ $key }}" aria-labelledby="self_car_{{ $key }}">
                        <div class="menu-item px-3">
                            
                            <a href="#" onclick="viewUser({{ $user->id }})" data-bs-toggle="modal" data-bs-target="#viewUserModal"
                                class="menu-link px-3">
                                <i class="fa fa-eye"></i>
                                View
                            </a>
							@can('users-edit')
							<a href="#" onclick="editUser({{ $user->id }})" data-bs-toggle="modal" data-bs-target="#editUserModal" class="menu-link px-3">
                               <i class="fa fa-edit"></i>
                                Edit
                            </a>
                             @endcan
                             @can('users-update-password')
                            <a href="#" onclick="editUserPassword({{ $user->id }})" data-bs-toggle="modal" data-bs-target="#editUserPasswordModal" class="menu-link px-3">
                                            <i class="fa fa-key"></i>
                                            Update Password
                            </a>
                             @endcan
                                                       
                                                     @can('users-delete')
                                                        <a class="menu-link px-3" onclick="confirmDelete({{ $user->id }})">
                                                            <i class="fa fa-trash"></i>
                                                            Delete
                                                        </a>
                                                        <form action="{{ route('admin.normal.users.delete', $user->id) }}"
                                                            id="delete_form_{{ $user->id }}" method="POST">
                                                            @method('DELETE')
                                                            @csrf
                                                        </form>
                                                        @endcan
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </td>
                                        @endcanany 

                                        
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                             <div class="row">
    <div class="col-md-12 d-flex justify-content-center" >
        {!! $users->links() !!}
    </div>
    <div class="mt-2" >
    Showing <strong>{{ $users->firstItem() }}</strong> to 
    <strong>{{ $users->lastItem() }}</strong> of 
    <strong>{{ $users->total() }}</strong> entries
</div>
</div>
<hr>
                            <div class="modal fade" id="editUserPasswordModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h5 class="modal-title">Update User Password</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <form id="editUserPasswordForm">
                                            @csrf
                                            <input type="hidden" id="password_user_id" name="id">

                                            <div class="modal-body">
                                                
                                                <!-- New Password -->
                                                <div class="mb-3 position-relative">
                                                    <label for="password" class="form-label">New Password</label>
                                                    <div class="input-group">
                                                        <input type="password" class="form-control" id="password" name="password" required>
                                                        <button type="button" class="btn btn-outline-secondary bg-secondary" onclick="togglePassword('password', this)">
                                                            <i class="fa fa-eye-slash"></i>
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Confirm Password -->
                                                <div class="mb-3 position-relative">
                                                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                                                    <div class="input-group">
                                                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                                                        <button type="button" class="btn btn-outline-secondary bg-secondary" onclick="togglePassword('password_confirmation', this)">
                                                            <i class="fa fa-eye-slash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <small class="text-danger">
                                                    Password must start with a capital letter, include a special character, and be at least 8 characters long
                                                </small>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">
                                                    <span class="spinner-border spinner-border-sm me-2 d-none" id="updatePasswordLoader"></span>
                                                    Update
                                                </button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>


    
                                                        
                            <!-- Edit User Modal -->
                            <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl">
                                    <form id="editUserForm">
                                        @csrf
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit User</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body row g-3">
                                                <input type="hidden" id="user_id">
                                                <div class="col-md-4">
                                                    <label>Prefix</label>
                                                    <input type="text" name="prefix" class="form-control" id="prefix">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Preferred Name</label>
                                                    <input type="text" name="preferred_name" class="form-control" id="preferred_name">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Middle Name</label>
                                                    <input type="text" name="middle" class="form-control" id="middle">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Maiden Name</label>
                                                    <input type="text" name="maiden_name" class="form-control" id="maiden_name">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Suffix</label>
                                                    <input type="text" name="suffix" class="form-control" id="suffix">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>First Name</label>
                                                    <input type="text" name="first_name" class="form-control" id="first_name">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Last Name</label>
                                                    <input type="text" name="last_name" class="form-control" id="last_name">
                                                </div>
                                                
                                                <div class="col-md-4">
                                                    <label>Username</label>
                                                    <input type="text" name="username" class="form-control" id="username" >
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Email</label>
                                                    <input type="email" name="email" class="form-control" id="email">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Cell Phone</label>
                                                    <input type="text" name="cell_phone" class="form-control" id="cell_phone">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Int Phone</label>
                                                    <input type="text" name="int_phone" class="form-control" id="int_phone">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Address</label>
                                                    <input type="text" name="address" class="form-control" id="address">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Address 2</label>
                                                    <input type="text" name="address2" class="form-control" id="address2">
                                                </div>
                                                
                                            
                                                <div class="col-md-4">
                                                    <label>Phone Number</label>
                                                    <input type="text"  name="mobile_number" class="form-control" id="mobile_number">
                                                </div>
                                                {{-- <div class="col-md-4">
                                                    <label>Date of Birth</label>
                                                    <input type="text" name="dob" class="form-control" id="dob">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Month of Birth</label>
                                                    <input type="text" name="dobMonth" class="form-control" id="dobMonth">
                                            </div> --}}
                                            <div class="col-md-4">
                                                <label>Year of Birth</label>
                                                <select name="dobYear" id="dobYear" class="form-control">
                                                    <option value="">Select Year</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label>Website</label>
                                                <input type="text" name="website" class="form-control" id="website">
                                            </div>
                                            <div class="col-md-4">
                                                <label>Company</label>
                                                <input type="text" name="company" class="form-control" id="company">
                                            </div>
                                            <div class="col-md-4">
                                                <label>City</label>
                                                <input type="text" name="city" class="form-control" id="city">
                                            </div>
                                            <div class="col-md-4">
                                                <label>State</label>
                                                <input type="text" name="state" class="form-control" id="state">
                                            </div>
                                            <div class="col-md-4">
                                                <label>Postal Code</label>
                                                <input type="text" name="postal_code" class="form-control" id="postal_code">
                                                <small class="text-danger">
                                                    (e.g., 12345 or 12345-6789)
                                                </small>
                                            </div>
                                            <div class="col-md-4">
                                            <label>Status</label>
                                            <select class="form-control" name="status" id="status">
                                                <option value="">Select Status</option>
                                                <option value="block">Block</option>
                                                <option value="unblock">Unblock</option>
                                            </select>
                                        </div>
                                            <!-- Add other fields as needed following same pattern -->
                                        </div>
                                        
                                        <div class="modal-footer mt-3">
                                            <button type="submit" class="btn btn-theme" id="updateBtn">
                                                 <span class="spinner-border spinner-border-sm d-none" id="updateLoader"></span>
                                                <span id="updateBtnText">Update</span>
                                            </button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        </div>
                                       </div>
                               </form>
    </div>
</div>
							<!-- User Details Modal -->
<div class="modal fade" id="viewUserModal" tabindex="-1" aria-labelledby="viewUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">User Details</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.user.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Import Members </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="csv_file" class="form-label">Choose CSV File</label>
                        <input type="file" name="csv_file" class="form-control" id="csv_file" accept=".csv" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
  {{-- Update this line to point to your categories table --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- Export Modal (Grouped like screenshot) -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <form id="exportForm" method="POST" action="{{ route('exportCSVUsersSelected') }}">
        @csrf
        <input type="hidden" name="from_date" value="{{ request('from_date') }}">
        <input type="hidden" name="to_date" value="{{ request('to_date') }}">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">User CSV Export - Setup Selector</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="row">
                    
                    <div class="col-md-3">
                        <div class="group-header">
                        <h6> Basic Info</h6>
                        <label for="select_all_plan">
                        <input type="checkbox" class="form-check-input group-select" data-group="basic-info" >
                        Check All
                       </label>
                        </div>
                        <div class="basic-info">
                        <x-checkbox name="plan_name" label="Plan Name" />
                        <x-checkbox name="user_status" label="Status" />
                        <x-checkbox name="prefix" label="Name Prefix" />
                        <x-checkbox name="preferred_name" label="Preferred Name" />
                        <x-checkbox name="middle" label="Middle Name" />
                        <x-checkbox name="maiden_name" label="Maiden Name" />
                        <x-checkbox name="use_maiden" label="Use Maiden Name" />
                        <x-checkbox name="first_name" label="First Name" />
                        <x-checkbox name="last_name" label="Last Name" />
                        <x-checkbox name="username" label="Username" />
                        <x-checkbox name="suffix" label="Name Suffix" />
                        <x-checkbox name="dob" label="Birth Date" />
                        </div>
                    </div>

                    <!-- Member Record - Main Contact -->
                    <div class="col-md-3">
                        <div class="group-header">
                        <h6>Contact & Dates</h6>
                        <label for="select_all_plan">
                        <input type="checkbox" class="form-check-input group-select" data-group="contact-info" >
                        Check All
                       </label>
                        </div>
                         <div class="contact-info">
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
                        
                    </div>
                    </div>

                    <div class="col-md-3">
                        <div class="group-header">
                        <h6>Address</h6>
                        <label for="select_all_plan">
                        <input type="checkbox" class="form-check-input group-select" data-group="address-info" >
                        Check All
                       </label>
                        </div>
                        <div class="address-info">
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
                    <div class="col-md-3">
                        <div class="group-header">
                        <h6>Company Info</h6>
                         </div>
                        <x-checkbox name="show_name" label="Company" />
                        <x-checkbox name="show_address" label="Website" />
                        
                    </div>

                </div>

               
                
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Get Records</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel & Close</button>
            </div>
        </div>
    </form>
  </div>
</div>
    <script>
        function fillter() {
            $.ajax({
                type: 'GET',
                url: "{{ route('admin.categories.index') }}",  {{-- Update the route to categories index --}}
                data: $('#search_form').serialize(),
                success: function(data) {
                    $('#table').html(data)
                }
            });
        }
    </script>
    
<script>
    // $(function() {
    //     $('.page-link').on('click', function(event) {
    //         event.preventDefault()
    //         var url = $(this).attr('href');
    //         $.ajax({
    //             type: 'GET',
    //             url: url,
    //             success: function(data) {
    //                 $('#table').html(data)
    //             }
    //         });
    //     });
    // });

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

function safeDate(date) {
    return date ? formatDateUS(date) : ' ';
}

function safeText(value) {
    return value ?? '';
}

function viewUser(id) {
    $.ajax({
        url: "{{ url('admin/normal/users/view') }}/" + id,
        method: 'GET',
        success: function (user) {

            const membership = user.memberships?.[0] ?? null;
            const plan = membership?.plan ?? null;

            const paymentHistories = membership?.payment_histories ?? [];
            const gateway = paymentHistories.length
                ? paymentHistories[paymentHistories.length - 1].payment_gateway
                : '';

            let html = `
            <div class="row fs-5">

                <!-- BASIC INFO -->
                <div class="col-md-4 mb-3">
                    <h6 class="text-primary fs-4">👤 Basic Info</h6>
                    <p><strong>Prefix:</strong> ${safeText(user.prefix)}</p>
                    <p><strong>First Name:</strong> ${safeText(user.first_name)}</p>
                    <p><strong>Preferred Name:</strong> ${safeText(user.preferred_name)}</p>
                    <p><strong>Middle:</strong> ${safeText(user.middle)}</p>
                    <p><strong>Maiden Name:</strong> ${safeText(user.maiden_name)}</p>
                    <p><strong>Use Maiden:</strong> ${safeText(user.use_maiden)}</p>
                    <p><strong>Last Name:</strong> ${safeText(user.last_name)}</p>
                    <p><strong>Suffix:</strong> ${safeText(user.suffix)}</p>
                    <p><strong>Year of Birth:</strong> ${safeText(user.dobYear)}</p>
                    <p><strong>Username:</strong> ${safeText(user.username)}</p>
                </div>

                <!-- CONTACT INFO -->
                <div class="col-md-4 mb-3">
                    <h6 class="text-info fs-4">🏠 Main Contact Information</h6>
                    <p><strong>Address:</strong> ${safeText(user.address)}</p>
                    <p><strong>Address2:</strong> ${safeText(user.address2)}</p>
                    <p><strong>Country:</strong> ${safeText(user.country)}</p>
                    <p><strong>State:</strong> ${safeText(user.state)}</p>
                    <p><strong>City:</strong> ${safeText(user.city)}</p>
                    <p><strong>Postal Code:</strong> ${safeText(user.postal_code)}</p>
                    <p><strong>Phone:</strong> ${safeText(user.mobile_number)}</p>
                    <p><strong>Email:</strong> ${safeText(user.email)}</p>
                </div>
            `;

            /* ================= MEMBERSHIP INFO ================= */
            if (membership) {
                html += `
                <div class="col-md-4 mb-3">
                    <h6 class="text-success fs-4">📅 Plan Details</h6>
                    <p><strong>Membership Number:</strong> ${membership.membership_number ?? ' '}</p>
                    <p><strong>Joining Date:</strong> ${safeDate(membership.joining_date ?? membership.created_at)}</p>
                    <p><strong>Plan Name:</strong> ${plan?.name ?? ' '} ${gateway === 'comp' ? '- Comp' : ''}</p>
                    <p><strong>Start Date:</strong> ${safeDate(membership.start_date)}</p>
                    ${plan && !plan.is_lifetime ? `<p><strong>Expire Date:</strong> ${safeDate(membership.end_date)}</p>` : ''}
                    <p><strong>Renewal Date:</strong> ${safeDate(membership.renewal_date)}</p>
                    <p><strong>Status:</strong> ${plan ? getPlanStatusBadge(plan, membership.end_date, membership.grace_end_date) : ' '}</p>
                    <p><strong>Deceased:</strong> ${membership.is_deceased == 1 ? 'Yes' : 'No'}</p>
                    <p><strong>Primary Member:</strong> ${
                            user.parent_user
                                ? `${user.parent_user.prefix ?? ' '} ${user.parent_user.first_name ?? ''} ${user.parent_user.last_name ?? ''}`
                                : 'Self'
                            }</p>
                </div>


                <!-- MEMBERSHIP UPDATE INFO -->
                <div class="col-md-4 mb-3">
                    <h6 class="text-warning fs-4">📝 Membership Update Info</h6>
                    <p><strong>Last Update Renewal Date:</strong> ${membership.last_update_renewal_date ? formatDateUS(membership.last_update_renewal_date) : ' '}</p>
                    <p><strong>Last Update Notes:</strong> ${safeText(user.last_update_notes)}</p>
                    <p><strong>Last Update Renew Membership:</strong> ${safeText(membership.last_update_renew_membership)}</p>
                    <p><strong>Last Update Membership:</strong> ${safeText(membership.last_update_membership)}</p>
                </div>

                
                `;
            } else {
                html += `
                <div class="col-md-4 mb-3">
                    <h6 class="text-muted fs-4">📅 Membership</h6>
                    <p>No membership purchase</p>
                </div>
                `;
            }

            /* ================= COMPANY + ADMIN ================= */
            html += `
                <div class="col-md-4 mb-3">
                    <h6 class="text-success fs-4">🏢 Company Info</h6> 
                    <p><strong>Company:</strong> ${safeText(user.company)}</p>
                    <p><strong>Website:</strong> ${safeText(user.website)}</p>
                </div>

                
 `;
 if (membership) {
                html += `
                 <!-- EMAIL NOTIFICATIONS -->
                <div class="col-md-4 mb-3">
                    <h6 class="text-dark fs-4">
                        <i class="fa fa-envelope text-primary me-2"></i>
                        Email Notifications
                    </h6>
                    <p><strong>30-Days Notification:</strong> ${showEmailDate(membership.notified_30days_at)}</p>
                    <p><strong>7-Days Notification:</strong> ${showEmailDate(membership.notified_7days_at)}</p>
                    <p><strong>Grace Period Notification:</strong> ${showEmailDate(membership.notified_grace_at)}</p>
                </div>
                 `;
                 } else {
                html += `
                
                `;
            }
html += `
<div class="col-md-4 mb-3">
                    <h6 class="text-warning fs-4">👤 Admin Info</h6>
                    <p><strong>Last Updated By:</strong> ${safeText(user.last_update)}</p>
                    <p><strong>Password Updated By:</strong> ${safeText(user.last_update_password)}</p>
                </div>
            </div>
           
 `;
            $('#userDetailsBody').html(html);
        },
        error: function () {
            $('#userDetailsBody').html('<p class="text-danger">Failed to load data.</p>');
        }
    });
}


</script>
<script>
    function editUserPassword(id) {
        $.get(`/admin/normal/users/${id}/edit`, function(user) {
            $('#password_user_id').val(user.id);
            // $('#first_name').val(user.first_name);
            // $('#last_name').val(user.last_name);
            // $('#email').val(user.email);
            // Continue for remaining fields... 
        });
    }

    $('#editUserPasswordForm').submit(function(e) {
        e.preventDefault();

        let id = $('#password_user_id').val();
        let formData = $(this).serialize();

        $('#updatePasswordBtn').attr('disabled', true);
        $('#updatePasswordLoader').removeClass('d-none');

        $.post(`/admin/normal/users/${id}/update/password`, formData, function(res) {
           if (res.success) {
            toastr.success(res.message); // ✅ Toastr success
            $('#editUserPasswordModal').modal('hide');
            setTimeout(() => location.reload(), 1500); // Wait for toast then reload
        }
        }).fail(function(xhr) {
            let msg = 'Update failed.';
        if (xhr.responseJSON && xhr.responseJSON.errors) {
            msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
        }
        toastr.error(msg); //
        }).always(function() {
        // 🔹 Button enable + loader hide
        $('#updatePasswordBtn').attr('disabled', false);
        $('#updatePasswordLoader').addClass('d-none');
    });;
    });
</script>
<script>
    function editUser(id) {
        $.get(`/admin/normal/users/${id}/edit`, function(user) {
            $('#user_id').val(user.id);
            $('#first_name').val(user.first_name);
            $('#last_name').val(user.last_name);
            $('#prefix').val(user.prefix);
            $('#username').val(user.username);
            $('#email').val(user.email);
            $('#mobile_number').val(user.mobile_number);
            $('#dob').val(user.dob);
            $('#dobMonth').val(user.dobMonth);
            $('#dobYear').val(user.dobYear);
            $('#website').val(user.website);
            $('#city').val(user.city);
            $('#state').val(user.state);
            $('#preferred_name').val(user.preferred_name);
            $('#middle').val(user.middle);
            $('#maiden_name').val(user.maiden_name);
            $('#suffix').val(user.suffix);
            $('#address2').val(user.address2);
            $('#int_phone').val(user.int_phone);
            $('#cell_phone').val(user.cell_phone);
            $('#preferred').val(user.preferred);
            $('#company').val(user.company);
            $('#address').val(user.address);
            $('#postal_code').val(user.postal_code);
            $('#status').val(user.status);
            // Continue for remaining fields... 
        });
    }

    $('#editUserForm').submit(function(e) {
        e.preventDefault();

        let id = $('#user_id').val();
        let formData = $(this).serialize();

         $('#updateBtn').attr('disabled', true);
        $('#updateLoader').removeClass('d-none');
        $('#updateBtnText').text('Updating...');

        $.post(`/admin/normal/users/${id}/update`, formData, function(res) {
           if (res.success) {
            toastr.success(res.message); // ✅ Toastr success
            $('#editUserModal').modal('hide');
            setTimeout(() => location.reload(), 1500); // Wait for toast then reload
        }
        }).fail(function(xhr) {
            let msg = 'Update failed.';
        if (xhr.responseJSON && xhr.responseJSON.errors) {
            msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
        }
        toastr.error(msg); //
        }).always(function() {
        // 🔹 Loader hide, button reset
        $('#updateBtn').attr('disabled', false);
        $('#updateLoader').addClass('d-none');
        $('#updateBtnText').text('Update');
    });
    });
</script>

{{-- <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    flatpickr("#from_date", {
        dateFormat: "m-d-Y"
    });

    flatpickr("#to_date", {
        dateFormat: "m-d-Y"
    });
</script> --}}

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/litepicker/dist/css/litepicker.css" />
<script src="https://cdn.jsdelivr.net/npm/litepicker/dist/litepicker.js"></script>
<script>
    // Initialize Start Date Picker
    const startPicker = new Litepicker({
        element: document.getElementById('from_date'),
        format: 'MM-DD-YYYY',
        dropdowns: {
            months: true,
            years: true
        },
        setup: (picker) => {
            picker.on('selected', (date) => {
                const endInput = document.getElementById('to_date');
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
  document.getElementById("int_phone").addEventListener("input", function(e) {
    let value = e.target.value.replace(/[^0-9+]/g, ""); // sirf + aur digits allow
    if (!value.startsWith("+")) {
        value = "+" + value; // hamesha + se start
    }
    e.target.value = value.substring(0, 15); // max 15 chars
});
</script> 
<script>

document.getElementById("mobile_number").addEventListener("input", function (e) {
    let x = e.target.value.replace(/\D/g, "").substring(0,10); // sirf 10 digit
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
    const select = document.getElementById("dobYear");
    const currentYear = new Date().getFullYear();

    for (let y = currentYear; y >= 1900; y--) {
        let opt = document.createElement("option");
        opt.value = y;
        opt.textContent = y;
        select.appendChild(opt);
    }
</script>
<script>
document.querySelector('input[name="postal_code"]').addEventListener('input', function (e) {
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
document.addEventListener('DOMContentLoaded', function () {
    // jab koi 'Select All' checkbox click ho
    document.querySelectorAll('.group-select').forEach(function (selectAll) {
        selectAll.addEventListener('change', function () {
            const groupClass = this.getAttribute('data-group');
            const checkboxes = document.querySelectorAll('.' + groupClass + ' input[type="checkbox"]');
            checkboxes.forEach(cb => cb.checked = this.checked);
        });
    });
});
</script>
@endsection
