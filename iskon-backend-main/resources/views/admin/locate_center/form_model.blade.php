<!-- Add Locate Modal -->
<div class="modal fade" id="addLocateModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title text-white">Add New Locate Center</h5>
                {{-- <button type="button" class="btn-close" data-bs-dismiss="modal"></button> --}}
            </div>

            <form id="addLocateForm" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-body">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Address</label>
                            <input type="text" name="address" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Map Path</label>
                            <input type="text" name="map_path" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Time From</label>
                            <input type="text" name="time_from" class="form-control timepicker" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Time To</label>
                            <input type="text" name="time_to" class="form-control timepicker" required>
                        </div>

                        

                        <div class="col-md-6 mb-3">
                            <label>State</label>
                            <select name="state" id="state" class="form-control state">
                                <option value="">Select State</option>
                            </select>
                            <span class="text-danger error-state"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>City</label>
                            <select name="city" id="city" class="form-control city">
                                <option value="">Select City</option>
                            </select>
                            <span class="text-danger error-city"></span>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label mb-0">Facilities</label>

                            </div>

                            <div id="facilityContainer" class="mt-2">
                                @foreach ($facilities as $facility)
                                    <div class="form-check">
                                        <input type="checkbox" name="facility_ids[]" value="{{ $facility->id }}"
                                            class="form-check-input" id="facility_{{ $facility->id }}">
                                        <label class="form-check-label" for="facility_{{ $facility->id }}">
                                            {{ $facility->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label>Image</label>
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">

                            <div class="mt-3">
                                <img id="image_preview" src="" class="rounded border d-none" width="120">
                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-theme" id="addLocationBtn">
                        <span class="btn-text"><i class="fas fa-save"></i> Save</span>
                        <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


{{-- Edit Center --}}
<div class="modal fade" id="editLocateModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title text-white">Add New Locate Center</h5>
                {{-- <button type="button" class="btn-close" data-bs-dismiss="modal"></button> --}}
            </div>

            <form id="editLocateForm" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Address</label>
                            <input type="text" name="address" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Map Path</label>
                            <input type="text" name="map_path" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Time From</label>
                            <input type="text" name="time_from" class="form-control timepicker" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Time To</label>
                            <input type="text" name="time_to" class="form-control timepicker" required>
                        </div>

                        

                        <div class="col-md-6 mb-3">
                            <label>State</label>
                            <select name="state" id="edit_state" class="form-control state">
                                <option value="">Select State</option>
                            </select>
                            <span class="text-danger error-state"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>City</label>
                            <select name="city" id="edit_city" class="form-control city">
                                <option value="">Select City</option>
                            </select>
                            <span class="text-danger error-city"></span>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label mb-0">Facilities</label>

                            </div>

                            <div id="facilityContainer" class="mt-2">
                                @foreach ($facilities as $facility)
                                    <div class="form-check">
                                        <input type="checkbox" name="facility_ids[]" value="{{ $facility->id }}"
                                            class="form-check-input" id="facility_{{ $facility->id }}">
                                        <label class="form-check-label" for="facility_{{ $facility->id }}">
                                            {{ $facility->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label>Image</label>
                            <input type="file" name="image" id="image" class="form-control"
                                accept="image/*">

                            <div class="mt-3">
                                <img id="edit_image_preview" src="" class="rounded border d-none"
                                    width="120">
                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-theme" id="updateCenterBtn">
                        <span class="btn-text"><i class="fas fa-save"></i> Update Center</span>
                        <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
