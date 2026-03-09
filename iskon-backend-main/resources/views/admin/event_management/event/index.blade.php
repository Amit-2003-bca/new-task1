@extends('admin.layouts.app')
@section('content')
    <div class="d-flex flex-column flex-column-fluid">

        <!--begin::Toolbar-->
        <div class="custom-app-toolbar">
            <div class="left">
                <p>Events</p>
                <ul>
                    <li>
                        <a href="#">Home</a>
                    </li>
                    <li>
                        <a href="#">Event List </a>
                    </li>
                </ul>
            </div>
            <div class="right">

                <!--end::Menu This Week-->

                {{--  --}}

            </div>

        </div>
        <!--end::Toolbar-->

        <!--begin::Content -->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container container-xxl">

            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->


        <div class="app-content flex-column-fluid">
            <div class="app-container container-xxl">
                @include('admin.layouts.alert_message')
                <div class="card">
                    <div class="card-body pt-0" id="page-section-body">
                        {{-- Export form --}}
                        <div class="page-section-head d-flex justify-content-between flex-wrap">
                            <div class="psh-left">

                            </div>
                            <div class="right">
                                @can('event-create')
                                    <a href="{{ route('admin.events.create') }}" class="btn btn-sm fw-bold text-white"
                                        style="background-color: #AB0635">
                                        <i class="fa fa-plus text-white" aria-hidden="true"></i>
                                        Create New Event
                                    </a>
                                @endcan
                                {{-- <a href="{{ route('admin.events.export.csv') }}" class="btn btn-sm fw-bold btn-success"><i
                                        class="fas fa-file-export"></i> Events to CSV</a> --}}

                            </div>
                        </div>
                        </form>
                        <form id="search_form">

                            <div class="page-section-head">
                                <div class="psh-left">
                                    <p>Event List </p>
                                </div>
                                <div class="psh-right">
                                    <div class="d-flex align-items-center position-relative">
                                        <input type="text" class="form-control form-control-solid w-250px ps-13"
                                            name="search_key" placeholder="Search" onkeyup="fillter()">
                                        <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <div id="table">

                            @include('admin.event_management.event.table')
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
                url: "{{ route('admin.events.index') }}",
                data: $('#search_form').serialize(),
                success: function(data) {
                    console.log(data)
                    $('#table').html(data)
                }
            });
        }
    </script>
    <script>
        $(document).ready(function() {
            // $('.toggleActiveBtn').on('click', function() {
            //     var vclassId = $(this).data('id');
            //     alert(vclassId);
            //     toggleActive(vclassId, $(this));
            // });

            $(document).on('click', '.toggleActiveBtn', function() {
                var vclassId = $(this).data('id');
                toggleActive(vclassId, $(this));
            });

            function toggleActive(id, button) {
                var csrfToken = "{{ csrf_token() }}";
                console.log(csrfToken);
                $.ajax({
                    url: '/admin/event/toggle-active/' + id,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token: csrfToken // Include the CSRF token in the data
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            // Update the button text or style based on the new is_active state
                            console.log(response);
                            //alert('Toggle success! New is_active state: ' + response.is_active);
                            button.text(response.is_active ? 'Published' : 'Unpublished');
                            window.location.reload();
                        } else {
                            alert('Toggle failed!');
                        }
                    },
                    error: function() {
                        alert('Toggle failed! Server error.');
                    }
                });
            }
        });
    </script>
@endsection
