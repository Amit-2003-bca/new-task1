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
                <p>Locate Center</p>
                <ul>
                    <li>
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                    </li>
                    <li>
                        <a href="#">Leader</a>
                    </li>
                </ul>
            </div>
            <button class="btn btn-theme" data-bs-toggle="modal" data-bs-target="#addLocateModal">
                <i class="fas fa-plus"></i> Add New
            </button>
        </div>

        <div class="app-content flex-column-fluid">
            <div class="app-container container-xxl">

                @include('admin.layouts.alert_message')
                <div class="card mt-4">


                    <div class="card-body pt-0" id="table">
                        <form method="GET" action="{{ route('admin.locate.center') }}" class="mb-4 mt-4">
                            <div class="row g-2 align-items-end">

                                <div class="col-md-3">
                                    <label class="form-label">Search</label>
                                    <input type="text" name="search" class="form-control" placeholder="Name / Phone"
                                        value="{{ request('search') }}">
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">State</label>
                                    <select name="state" class="form-control ">
                                        <option value="">All State</option>
                                        @foreach ($centers->pluck('state')->unique() as $state)
                                            <option value="{{ $state }}"
                                                {{ request('state') == $state ? 'selected' : '' }}>
                                                {{ $state }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">City</label>
                                    <select name="city" class="form-control">
                                        <option value="">All City</option>
                                        @foreach ($centers->pluck('city')->unique() as $city)
                                            <option value="{{ $city }}"
                                                {{ request('city') == $city ? 'selected' : '' }}>
                                                {{ $city }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active
                                        </option>
                                        <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-3 d-flex gap-2">
                                    <button class="btn btn-theme w-50">
                                        <i class="fa fa-search"></i> Filter
                                    </button>

                                    <a href="{{ route('admin.locate.center') }}" class="btn btn-secondary w-50">
                                        Reset
                                    </a>
                                </div>

                            </div>
                        </form>
                        <div class="d-flex justify-content-end mt-3 mb-3">

                        </div>
                        <table id="dataTable2"
                            class="table table-hover table-bordered table-striped align-middle fs-6 gy-5">

                            <thead class="data_tables">
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th class="text-center">Name</th>
                                    <th class="text-center">Address</th>
                                    <th class="text-center">Phone</th>
                                    {{-- <th class="text-center">Time</th> --}}
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="fw-semibold text-gray-600">
                                @foreach ($centers as $index => $data)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <img src="{{ $data->image }}" alt="{{ $data->name }}"
                                                style="width:50px;height:50px;object-fit:cover;border-radius:6px;">
                                        </td>
                                        <td>{{ $data->name ?? ' ' }}</td>
                                        <td class="text-center">
                                            {{ \Illuminate\Support\Str::words($data->address, 5, '...') }}</td>
                                        <td class="text-center">{{ $data->phone ?? ' ' }}</td>
                                        {{-- <td class="text-center">{{ $data->time_from ?? ' ' }} -
                                            {{ $data->time_to ?? ' ' }}
                                        </td> --}}

                                        <td class="text-center">
                                            <button
                                                class="btn btn-sm toggleStatusBtn text-white 
        {{ $data->status == 1 ? 'btn-success' : 'btn-danger' }}"
                                                data-id="{{ $data->id }}" data-status="{{ $data->status }}">

                                                {{ $data->status == 1 ? 'Active' : 'Inactive' }}
                                            </button>
                                        </td>
                                        <td class="text-center">

                                            <button type="button" class="btn btn-sm btn-theme editCenterBtn"
                                                data-id="{{ $data->id }}">
                                                <i class="fa fa-edit"></i>
                                            </button>

                                            <button type="button" class="btn btn-sm btn-danger deleteCenterBtn"
                                                data-id="{{ $data->id }}">
                                                <i class="fa fa-trash"></i>
                                            </button>

                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>

                        <div class="d-flex justify-content-end mt-3">
                            {{ $centers->withQueryString()->links() }}
                        </div>

                        <div class="mt-2">
                            Showing <strong>{{ $centers->firstItem() }}</strong> to
                            <strong>{{ $centers->lastItem() }}</strong> of
                            <strong>{{ $centers->total() }}</strong> entries
                        </div>


                    </div>
                </div>

            </div>
        </div>
    </div>
    @include('admin.locate_center.form_model')
    <script>
        $(document).ready(function() {

            $('#addLocateForm').submit(function(e) {

                e.preventDefault();

                let formData = new FormData(this);
                let button = $('#addLocationBtn'); // make sure id correct hai

                // Clear old errors
                $('.text-danger').text('');
                $('.form-control').removeClass('is-invalid');

                // Loader start
                button.prop('disabled', true);
                button.find('.btn-text').text('Saving...');
                button.find('.spinner-border').removeClass('d-none');

                $.ajax({
                    url: "{{ route('admin.locate.center.store') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,

                    success: function(response) {

                        if (response.status) {

                            $('#addLocateModal').modal('hide');
                            $('#addLocateForm')[0].reset();

                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });

                            setTimeout(function() {
                                location.reload();
                            }, 2000);
                        }
                    },

                    error: function(xhr) {

                        // Loader stop
                        button.prop('disabled', false);
                        button.find('.btn-text').text('Save Center');
                        button.find('.spinner-border').addClass('d-none');

                        if (xhr.status === 422) {

                            let errors = xhr.responseJSON.errors;

                            $.each(errors, function(key, value) {

                                $('.error-' + key).text(value[0]);
                                $('[name="' + key + '"]').addClass('is-invalid');

                            });

                        } else {

                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'Something went wrong!'
                            });
                        }
                    }
                });
            });

        });


        $(document).on('click', '.editCenterBtn', function() {

            let id = $(this).data('id');

            $.get("{{ route('admin.locate.center.edit', ':id') }}".replace(':id', id), function(response) {

                if (response.status) {

                    let data = response.data;

                    $('#edit_id').val(data.id);
                    $('#editLocateModal input[name="name"]').val(data.name);
                    $('#editLocateModal input[name="address"]').val(data.address);
                    $('#editLocateModal input[name="phone"]').val(data.phone);
                    $('#editLocateModal input[name="time_from"]').val(data.time_from);
                    $('#editLocateModal input[name="time_to"]').val(data.time_to);
                    $('#editLocateModal input[name="map_path"]').val(data.map_path);
                    // ✅ State set map_path
                    let stateDropdown = $('#editLocateModal .state');
                    stateDropdown.val(data.state);

                    // State ka id nikalna
                    let stateId = stateDropdown.find('option:selected').data('id');

                    // Cities load karna
                    loadCities(stateId, '#editLocateModal .city');

                    // City select karna
                    setTimeout(function() {
                        $('#editLocateModal .city').val(data.city);
                    }, 100);
                    // 👇 Yaha add karein
                    if (data.image) {
                        $('#edit_image_preview')
                            .attr('src', data.image)
                            .removeClass('d-none');
                    } else {
                        $('#edit_image_preview').addClass('d-none');
                    }
                    // Facilities reset
                    $('#editLocateModal input[name="facility_ids[]"]').prop('checked', false);

                    if (data.facilities) {

                        let facilities = data.facilities;

                        if (typeof facilities === 'string') {
                            facilities = JSON.parse(facilities);
                        }

                        facilities.forEach(function(fid) {
                            $('#editLocateModal #facility_' + fid).prop('checked', true);
                        });
                    }

                    $('#editLocateModal').modal('show');
                }
            });
        });



        $('#editLocateForm').submit(function(e) {

            e.preventDefault();

            let formData = new FormData(this);
            let button = $('#updateCenterBtn');

            // Loader start
            button.prop('disabled', true);
            button.find('.btn-text').text('Updating...');
            button.find('.spinner-border').removeClass('d-none');

            $.ajax({
                url: "{{ route('admin.locate.center.update') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,

                success: function(response) {

                    if (response.status) {

                        $('#editLocateModal').modal('hide');

                        Swal.fire({
                            icon: 'success',
                            title: 'Updated!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });

                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    }
                },

                error: function(xhr) {

                    // Loader stop
                    button.prop('disabled', false);
                    button.find('.btn-text').text('Update Center');
                    button.find('.spinner-border').addClass('d-none');

                    if (xhr.status === 422) {

                        let errors = xhr.responseJSON.errors;

                        $.each(errors, function(key, value) {
                            $('.error-' + key).text(value[0]);
                        });

                    } else {

                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong!'
                        });
                    }
                }
            });
        });

        $(document).on('click', '.deleteCenterBtn', function() {

            let id = $(this).data('id');
            let button = $(this);

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {

                if (result.isConfirmed) {

                    button.prop('disabled', true);
                    button.find('.btn-text').text('Deleting...');

                    $.ajax({
                        url: "{{ route('admin.locate.center.destroy', ':id') }}".replace(':id',
                            id),
                        type: "POST",
                        data: {
                            _method: "DELETE",
                            _token: "{{ csrf_token() }}"
                        },

                        success: function(response) {

                            if (response.status) {

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: response.message,
                                    timer: 2000,
                                    showConfirmButton: false
                                });

                                setTimeout(function() {
                                    location.reload();
                                }, 2000);
                            }
                        },

                        error: function() {

                            button.prop('disabled', false);
                            button.find('.btn-text').text('Delete');

                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'Something went wrong!'
                            });
                        }
                    });
                }
            });
        });
    </script>

    <script>
        let statesData = [];

        $(document).ready(function() {

            fetch("{{ asset('data/states_cities.json') }}")
                .then(res => res.json())
                .then(data => {

                    // Only India states
                    let indiaStates = data.filter(state => state.country_id == 101);

                    // IMPORTANT
                    statesData = indiaStates;

                    let stateDropdown = $('.state');

                    stateDropdown.html('<option value="">Select State</option>');

                    indiaStates.forEach(function(state) {

                        stateDropdown.append(
                            `<option value="${state.name}" data-id="${state.id}">${state.name}</option>`
                        );

                    });

                });

        });


        // state change → cities load
        $(document).on('change', '.state', function() {

            let stateId = $(this).find(':selected').data('id');
            let currentForm = $(this).closest('form');
            let cityDropdown = currentForm.find('.city');

            cityDropdown.html('<option value="">Select City</option>');

            if (!stateId) return;

            let selectedState = statesData.find(state => state.id == stateId);

            if (selectedState) {

                selectedState.cities.forEach(function(city) {

                    cityDropdown.append(
                        `<option value="${city.name}">${city.name}</option>`
                    );

                });

            }

        });

        function loadCities(stateId, citySelector) {

            let cityDropdown = $(citySelector);

            cityDropdown.html('<option value="">Select City</option>');

            if (!stateId) return;

            let selectedState = statesData.find(state => state.id == stateId);

            if (selectedState) {

                selectedState.cities.forEach(function(city) {

                    cityDropdown.append(
                        `<option value="${city.name}">${city.name}</option>`
                    );

                });

            }

        }


        $(document).on('click', '.toggleStatusBtn', function() {

            let button = $(this);
            let id = button.data('id');

            $.ajax({

                url: "{{ route('admin.locate.center.update.status') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id
                },

                success: function(response) {

                    if (response.status) {

                        if (response.new_status == 1) {

                            button.removeClass('btn-danger')
                                .addClass('btn-success')
                                .text('Active');

                        } else {

                            button.removeClass('btn-success')
                                .addClass('btn-danger')
                                .text('Inactive');

                        }

                    }

                }

            });

        });
    </script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Select option",
                allowClear: true,
                width: '100%'
            });
        });
    </script>
@endsection
