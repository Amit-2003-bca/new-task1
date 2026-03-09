@extends('admin.layouts.app')
@section('title', 'Facility Management')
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
                <p>Facility</p>
                <ul>
                    <li>
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                    </li>
                    <li>
                        <a href="#">Facility</a>
                    </li>
                </ul>
            </div>
            <div class="right">

            </div>
        </div>

        <div class="app-content flex-column-fluid">
            <div class="app-container container-xxl">

                @include('admin.layouts.alert_message')
                <div class="card mt-4">


                    <div class="card-body pt-0" id="table">

                        <div class="d-flex justify-content-end mt-3 mb-3">
                            <button class="btn btn-theme" data-bs-toggle="modal" data-bs-target="#addFacilityModal">
                                <i class="fas fa-plus"></i> Add New
                            </button>
                        </div>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th width="150">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($facilities as $facility)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $facility->name }}</td>
                                        <td>
                                            @if ($facility->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-theme editBtn"
                                                data-id="{{ $facility->id }}"><i class="fa fa-edit"></i></button>

                                            <button class="btn btn-sm btn-danger deleteBtn"
                                                data-id="{{ $facility->id }}"><i class="fa fa-trash"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-end mt-3">
                            {{ $facilities->withQueryString()->links() }}
                        </div>

                        <div class="mt-2">
                            Showing <strong>{{ $facilities->firstItem() }}</strong> to
                            <strong>{{ $facilities->lastItem() }}</strong> of
                            <strong>{{ $facilities->total() }}</strong> entries
                        </div>


                    </div>
                </div>

            </div>
        </div>
    </div>
    {{-- Model --}}
    <div class="modal fade" id="addFacilityModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <form id="addFacilityForm">
                    @csrf

                    <div class="modal-header">
                        <h5 class="text-white">Add Facility</h5>
                    </div>

                    <div class="modal-body">

                        <div id="facilityInputContainer">

                            <div class="input-group mb-2 facilityRow">
                                <input type="text" name="name[]" class="form-control" placeholder="Facility Name"
                                    required>

                                <button type="button" class="btn btn-success addMoreBtn">
                                    +
                                </button>
                            </div>

                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Close
                        </button>

                        <button type="submit" class="btn btn-primary">
                            Save All
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
<div class="modal fade" id="editFacilityModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="editFacilityForm">
                @csrf
                <input type="hidden" id="edit_id">

                <div class="modal-header">
                    <h5 class="text-white">Edit Facility</h5>
                </div>

                <div class="modal-body">
                    <input type="text"
                           id="edit_name"
                           name="name"
                           class="form-control"
                           required>
                </div>

                <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Close
                        </button>
                    <button type="submit"
                            class="btn btn-primary">
                        Update
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
    {{-- end --}}

@section('script')
<script>
    $(document).on('click', '.addMoreBtn', function(){

        let newRow = `
            <div class="input-group mb-2 facilityRow">
                <input type="text"
                       name="name[]"
                       class="form-control"
                       placeholder="Facility Name"
                       required>

                <button type="button"
                        class="btn btn-danger removeBtn">
                    -
                </button>
            </div>
        `;

        $('#facilityInputContainer').append(newRow);
    });

    $(document).on('click', '.removeBtn', function(){
        $(this).closest('.facilityRow').remove();
    });

</script>
<script>

$('#addFacilityForm').submit(function(e){
    e.preventDefault();

    $.post("{{ route('admin.facility.store') }}",
        $(this).serialize(),
        function(response){
            if(response.status){
                location.reload();
            }
        }
    );
});

// EDIT
$('.editBtn').click(function(){
    let id = $(this).data('id');
    // alert(id);
    $.get("{{ route('admin.facility.edit', ':id') }}".replace(':id', id), function(data){
        $('#edit_id').val(data.id);
        $('#edit_name').val(data.name);
        $('#editFacilityModal').modal('show');
    });
});

// UPDATE
$('#editFacilityForm').submit(function(e){
    e.preventDefault();

    let id = $('#edit_id').val();

    $.post("{{ route('admin.facility.update', ':id') }}".replace(':id', id),
        $(this).serialize(),
        function(response){
            if(response.status){
                location.reload();
            }
        }
    );
});

// DELETE
$('.deleteBtn').click(function(){

    if(!confirm('Are you sure?')) return;

    let id = $(this).data('id');

    $.ajax({
        url: "{{ route('admin.facility.delete', ':id') }}".replace(':id', id),
        type: 'DELETE',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response){
            if(response.status){
                location.reload();
            }
        }
    });
});


</script>
@endsection
@endsection