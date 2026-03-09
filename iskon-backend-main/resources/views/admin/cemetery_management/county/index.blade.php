@extends('admin.layouts.app')
@section('content')
    <div class="d-flex flex-column flex-column-fluid">
        <div class="custom-app-toolbar">
            <div class="left">
                <p>County</p>
                <ul>
                    {{-- <li>
                            <a href="{{ url()->previous() }}">Home</a>
                        </li> --}}
                    <li>
                        <a href="#">County List </a>
                    </li>
                </ul>
            </div>
            <div class="right">

                <!--end::Menu This Week-->

                {{--  --}}

            </div>

        </div>

        <div class="app-content flex-column-fluid">
            <div class="app-container container-xxl">
                @include('admin.layouts.alert_message')
                <div class="card">
                    <div class="card-body pt-0">

                        <form id="search_form">
                            <div class="row">
                                <div class="col-md-8"></div>

                                {{-- <div class="col-md-4">
                                        <div class="position-relative mt-10 mb-10 w-150px me-3">
                                            <select class="form-select form-select-solid" data-control="select2" data-hide-search="true" data-placeholder="Status" data-kt-ecommerce-order-filter="status" name="search_status" onchange="fillter()">
                                                <option>All</option>
                                                <option value="1">Active</option>
                                                <option value="0">Deactive</option>
                                            </select>
                                        </div>
                                    </div> --}}
                            </div>
                        </form>
                        <div id="table">
                            <div class="d-flex justify-content-end mt-3">
                                @can('cemeteries-create')
                                    <a href="{{ route('admin.county.create') }}" class="btn btn-sm fw-bold text-white"
                                        style="background-color:#AB0635">
                                        <i class="fa fa-plus text-white" aria-hidden="true"></i>
 Create New County
                                    </a>
                                @endcan
                            </div>
                            @include('admin.cemetery_management.county.table')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillter() {
            $.ajax({
                type: 'GET',
                url: "{{ route('admin.business-categories.index') }}",
                data: $('#search_form').serialize(),
                success: function(data) {
                    $('#table').html(data)
                }
            });
        }
    </script>
@endsection
