<!DOCTYPE html>
<html lang="en">

<head>
    <title>
        @yield('title', env('APP_NAME'))
    </title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" href="{{ url('logo/iskcon_logo.png') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="{{ asset('backend/admin/css/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/admin/css/vis-timeline.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/admin/css/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/admin/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/admin/css/custom.css') }}" rel="stylesheet" type="text/css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <link href="{{ asset('backend/admin/css/style.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/admin/css/event-list.css') }}" rel="stylesheet" type="text/css" />
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <link href="{{ asset('backend/admin/css/asit.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/admin/css/pages.css') }}" rel="stylesheet" type="text/css" />

    <script src="https://cdn.datatables.net/2.1.3/css/dataTables.dataTables.min.css"></script>

    {{-- <link rel="stylesheet" href="https://cdn.datatables.net/2.1.3/css/dataTables.bootstrap5.css"> --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.9.1/dist/summernote.min.css"
        integrity="sha256-wxPsSfYElt0HPUyAf/IPv/i+pgccSji0HHoc17DAhVE=" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
    <style>
        .app-sidebar-menu.overflow-hidden.flex-column-fluid {
            background-color: #B84637;
        }

        .data_tables th {
            background-color: #B84637 !important;
            color: #ffffff !important;
        }

        .data_tables {
            background-color: #B84637 !important;
        }

        .active>.page-link,
        .page-link.active {
            background-color: #B84637 !important;
        }

        .btn-theme {
            background-color: #B84637;
            color: #ffffff;
            border: 1px solid #B84637;
        }

        .btn-theme i {
            color: #ffffff !important;
        }

        .btn-theme:hover,
        .btn-theme:focus,
        .btn-theme:active {
            background-color: #B84637;
            color: #ffffff;
            border: 1px solid #B84637;
            box-shadow: none;
            /* Bootstrap blue glow remove karega */
        }
    </style>
</head>

<body id="kt_app_body" data-kt-app-layout="dark-sidebar" data-kt-app-header-fixed="true"
    data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true"
    data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true"
    data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default">
    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
        <div class="app-page flex-column flex-column-fluid" id="kt_app_page">

            @include('admin.layouts.nav')

            <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">

                @include('admin.layouts.sidebar')

                <div class="app-main flex-column flex-row-fluid" id="kt_app_main">

                    @yield('content')

                    <div id="kt_app_footer" class="app-footer">
                        <div {{-- Copyright and it's Date --}}
                            class="app-container container-fluid d-flex justify-content-center flex-column flex-md-row flex-center flex-md-stack py-3">
                            <div class="text-dark order-2 order-md-1">
                                <span class="text-muted fw-semibold me-1">Copyright - &copy; {{ date('Y') }}
                                </span>
                                <a href="javascript:void(0);" class="text-gray-800 cursor-default"><b>ISKCON<b></a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
        <i class="ki-duotone ki-arrow-up">
            <span class="path1"></span>
            <span class="path2"></span>
        </i>
    </div>
    <script src="{{ asset('backend/admin/js/plugins.bundle.js') }}"></script>
    <script src="{{ asset('backend/admin/js/scripts.bundle.js') }}"></script>
    <script src="{{ asset('backend/admin/js/datatables.bundle.js') }}"></script>
    <script src="{{ asset('backend/admin/js/vis-timeline.bundle.js') }}"></script>
    <script src="{{ asset('backend/admin/js/save-product.js') }}"></script>
    <script src="{{ asset('backend/admin/js/formrepeater.bundle.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js"></script>

    <script>
        $(function() {
            // Summernote
            $('.summernote').summernote()
        })
    </script>
    {{-- <script src="https://cdn.datatables.net/2.1.3/js/dataTables.min.js"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                responsive: true,
                pageLength: 10,
                ordering: true,
                columnDefs: [{
                        orderable: false,
                        targets: -1
                    } // "Action" column ko sorting se disable
                ]
            });
        });
    </script>
    
    <script>
    flatpickr(".timepicker", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "h:i K",
        time_24hr: false
    });

    flatpickr(".timepicker", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "h:i K",
        time_24hr: false
    });
</script>
    {{-- <script>
            
        $(document).ready(function(){
            $('#myDataTable').DataTable();
        })
    </script> --}}
    @yield('script')
    
</body>

</html>
