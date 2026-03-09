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
                <p>Leadership</p>
                <ul>
                    <li>
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                    </li>
                    <li>
                        <a href="#">Leader</a>
                    </li>
                </ul>
            </div>
            <div >
                <button class="btn btn-theme" data-bs-toggle="modal" data-bs-target="#addLeaderModal">
                                <i class="fas fa-plus"></i> Add New
                            </button>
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
                <div class="card mt-4">

                   
                    <div class="card-body pt-0" id="table">
                        
                        <div class="d-flex justify-content-end mt-3 mb-3">
                             <form method="GET" action="{{ route('admin.leadership') }}" class="mb-3">
                        <div class="row">

                            <div class="col-md-3">
                                <input type="text" name="search" class="form-control" placeholder="Search Name"
                                    value="{{ request('search') }}">
                            </div>

                            <div class="col-md-3">
                                <input type="text" name="designation" class="form-control" placeholder="Designation"
                                    value="{{ request('designation') }}">
                            </div>

                            <div class="col-md-2">
                                <select name="status" class="form-control">
                                    <option value="">All Status</option>
                                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Active</option>
                                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Inactive
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <button class="btn btn-theme w-100">
                                    <i class="fa fa-search"></i> Filter
                                </button>
                            </div>

                            <div class="col-md-2">
                                <a href="{{ route('admin.leadership') }}" class="btn btn-secondary w-100">
                                    Reset
                                </a>
                            </div>

                        </div>
                    </form>
                            
                        </div>
                        <table id="dataTable2"
                            class="table table-hover table-bordered table-striped align-middle fs-6 gy-5">

                            <thead class="data_tables">
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th class="text-center">Name</th>
                                    <th class="text-center">Designation</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="fw-semibold text-gray-600">
                                @foreach ($leaders as $index => $data)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <img src="{{ $data->profile_image }}" alt="{{ $data->name }}"
                                                style="width:50px;height:50px;object-fit:cover;border-radius:6px;">
                                        </td>
                                        <td>{{ $data->name ?? ' ' }}</td>
                                        <td class="text-center">{{ $data->designation ?? ' ' }}</td>

                                        <td class="text-center">
                                            <button
                                                class="btn btn-sm text-white toggleLeaderStatus 
        {{ $data->status == 0 ? 'btn-success' : 'btn-danger' }}"
                                                data-id="{{ $data->id }}" data-status="{{ $data->status }}">

                                                {{ $data->status == 0 ? 'Active' : 'Inactive' }}
                                            </button>
                                        </td>
                                        <td class="text-center">

                                            <button type="button" class="btn btn-sm btn-theme editLeaderBtn"
                                                data-id="{{ $data->id }}">
                                                <i class="fa fa-edit"></i>
                                            </button>

                                            <button type="button" class="btn btn-sm btn-danger deleteLeaderBtn"
                                                data-id="{{ $data->id }}">
                                                <i class="fa fa-trash"></i>
                                            </button>

                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>

                        <div class="d-flex justify-content-end mt-3">
                            {{ $leaders->withQueryString()->links() }}
                        </div>

                        <div class="mt-2">
                            Showing <strong>{{ $leaders->firstItem() }}</strong> to
                            <strong>{{ $leaders->lastItem() }}</strong> of
                            <strong>{{ $leaders->total() }}</strong> entries
                        </div>


                    </div>
                </div>

            </div>
        </div>
    </div>
    @include('admin.leadership.from_model')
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
        $(document).ready(function() {

            $('#addLeaderForm').on('submit', function(e) {
                e.preventDefault();

                let formData = new FormData(this);

                $.ajax({
                    url: "{{ route('admin.leadership.store') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        $('.text-danger').remove();
                        // $('#addLeaderForm button[type="submit"]').prop('disabled', true);
                        $('#addLeaderBtn').prop('disabled', true);
                        $('#addLeaderBtn .btn-text').text('Saving...');
                        $('#addLeaderBtn .spinner-border').removeClass('d-none');
                    },
                    success: function(response) {

                        $('#addLeaderBtn').prop('disabled', false);
                        $('#addLeaderBtn .btn-text').text('Save Leader');
                        $('#addLeaderBtn .spinner-border').addClass('d-none');

                        if (response.status) {
                            alert(response.message);
                            $('#addLeaderModal').modal('hide');
                            $('#addLeaderForm')[0].reset();
                            location.reload();
                        }
                    },
                    error: function(xhr) {

                        $('#addLeaderForm button[type="submit"]').prop('disabled', false);
                        $('#addLeaderBtn').prop('disabled', false);
                        $('#addLeaderBtn .btn-text').text('Save Leader');
                        $('#addLeaderBtn .spinner-border').addClass('d-none');
                        if (xhr.status === 422) {

                            let errors = xhr.responseJSON.errors;

                            $.each(errors, function(key, value) {
                                $('[name="' + key + '"]').after(
                                    '<span class="text-danger">' + value[0] +
                                    '</span>');
                            });
                        } else {
                            alert('Something went wrong!');
                        }
                    }
                });
            });

        });


        // Edit
        // OPEN EDIT MODAL
        $(document).on('click', '.editLeaderBtn', function() {

            let id = $(this).data('id');

            $.get("{{ url('admin/leadership') }}/" + id + "/edit", function(response) {

                if (response.status) {

                    let leader = response.leader;

                    $('#edit_id').val(leader.id);
                    $('#edit_name').val(leader.name);
                    $('#edit_designation').val(leader.designation);
                    $('#edit_status').val(leader.status);
                    $('#edit_biography').summernote('code', leader.biography);

                    if (leader.profile_image) {
                        $('#old_image_preview')
                            .attr('src', leader.profile_image);
                    } else {
                        $('#old_image_preview')
                            .attr('src', '')
                            .hide();
                    }

                    $('#editLeaderModal').modal('show');
                }
            });
        });


        // UPDATE DATA
        $('#editLeaderForm').on('submit', function(e) {
            e.preventDefault();

            let id = $('#edit_id').val();
            let formData = new FormData(this);

            $.ajax({
                url: "{{ url('admin/leadership') }}/" + id + "/update",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    $('#updateLeaderBtn').prop('disabled', true);
                    $('#updateLeaderBtn .btn-text').text('Updating...');
                    $('#updateLeaderBtn .spinner-border').removeClass('d-none');
                },
                success: function(response) {

                    $('#updateLeaderBtn').prop('disabled', false);
                    $('#updateLeaderBtn .btn-text').text('Update Leader');
                    $('#updateLeaderBtn .spinner-border').addClass('d-none');

                    if (response.status) {
                        alert(response.message);
                        $('#editLeaderModal').modal('hide');
                        location.reload();
                    }
                },
                error: function(xhr) {

                    $('#updateLeaderBtn').prop('disabled', false);
                    $('#updateLeaderBtn .btn-text').text('Update Leader');
                    $('#updateLeaderBtn .spinner-border').addClass('d-none');

                    alert(xhr.responseJSON?.error || 'Update failed');
                }
            });
        });

        $('#profile_image').on('change', function() {

            let file = this.files[0];

            if (file) {

                // File type validation
                if (!file.type.startsWith('image/')) {
                    alert('Please select a valid image file.');
                    $(this).val('');
                    return;
                }

                let reader = new FileReader();

                reader.onload = function(e) {
                    $('#image_preview')
                        .attr('src', e.target.result)
                        .removeClass('d-none');
                };

                reader.readAsDataURL(file);
            }
        });


        $('#edit_profile_image').on('change', function() {

            let file = this.files[0];

            if (file) {

                if (!file.type.startsWith('image/')) {
                    alert('Please select a valid image file.');
                    $(this).val('');
                    return;
                }

                let reader = new FileReader();

                reader.onload = function(e) {
                    $('#old_image_preview')
                        .attr('src', e.target.result);
                };

                reader.readAsDataURL(file);
            }
        });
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
    <script>
        $(document).on('click', '.deleteLeaderBtn', function() {

            let id = $(this).data('id');
            let row = $(this).closest('tr');

            if (confirm('Are you sure you want to delete this leader?')) {

                $.ajax({
                    url: "{{ url('admin/leadership') }}/" + id,
                    type: "DELETE",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {

                        if (response.status) {
                            row.remove();
                            alert(response.message);
                        }
                    },
                    error: function(xhr) {
                        alert(xhr.responseJSON?.error || 'Delete failed!');
                    }
                });

            }

        });


        $(document).on('click', '.toggleLeaderStatus', function() {

            let button = $(this);
            let id = button.data('id');

            $.ajax({
                url: "{{ route('admin.leader.status.update') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id
                },

                success: function(response) {

                    if (response.status) {

                        if (response.new_status == 0) {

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
@endsection
