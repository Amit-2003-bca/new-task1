@extends('admin.layouts.app')
@section('content')
    <div class="d-flex flex-column flex-column-fluid">

        <div class="custom-app-toolbar">
            <div class="left">
                <p>Subscription Management</p>
                <ul>
                    <li>
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                    </li>
                    <li>
                        <a href="#">Subscription</a>
                    </li>
                </ul>
            </div>
            <div class="right">
                @canany('plan-create')
                    <a href="{{ route('admin.subscription.create') }}" class="btn btn-primary">
                        Add New Membership
                    </a>
                @endcanany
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
                        

                    <table id="dataTable" class="table align-middle table-row-dashed fs-6 gy-5">
                        <thead style="background-color:#00315C; color: white;">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Allow Member</th>
                                <th>Created</th>.
                                <th>Last Updated By</th>.
                               @canany(['plan-edit','plan-delete'])
                                <th>Action</th>
                               @endcanany
                                {{-- <th></th>
                                <th></th> --}}
                            </tr>
                        </thead>
    <tbody class="fw-semibold text-gray-600">
    @foreach ($data as $key => $item)
    <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->allow_member ?? '--'}}</td>
                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('m/d/Y') }}</td>
                            <td>{{ $item->last_update ?? '--'}}</td>
                            {{-- <td>
                                <a href="{{ route('admin.subscription.edit', encrypt($item->id)) }}"
                                    class="btn btn-sm btn-primary">Edit</a>
                            </td> --}}
                            @canany(['plan-edit','plan-delete'])
                            <td >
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
                                                 @can('plan-edit')
                                                <a href="{{ route('admin.subscription.edit', encrypt($item->id)) }}"
                                                    class="menu-link px-3">
                                                    <i class="fa fa-edit"></i>
                                                    Edit
                                                </a>
                                           @endcan
                                            @canany('plan-delete')
                                            <a class="menu-link px-3" onclick="confirmDelete({{ $item->id }})">
                                            <i class="fa fa-trash"></i>
                                            Delete
                                        </a>
                                           <form action="{{ route('admin.subscription.destroy', encrypt($item->id)) }}" id="delete_form_{{ $item->id }}" method="POST"
                                                >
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
<hr>


<!-- <script>
    $(function() {
        $('.page-link').on('click', function(event) {
            event.preventDefault()
            var url = $(this).attr('href');
            $.ajax({
                type: 'GET',
                url: url,
                success: function(data) {
                    $('#table').html(data)
                }
            });
        });
    });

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
</script> -->




                    </div>
                </div>

            </div>
        </div>
    </div>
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
   @endsection
