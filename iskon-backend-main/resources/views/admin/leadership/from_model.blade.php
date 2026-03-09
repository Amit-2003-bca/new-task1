<!-- Add Leader Modal -->
<div class="modal fade" id="addLeaderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add New Leader</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="addLeaderForm" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-body">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Designation</label>
                            <input type="text" name="designation" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control" required>
                                <option value="0">Active</option>
                                <option value="1">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label>Biography</label>
                            <textarea name="biography" class="form-control summernote" rows="4"></textarea>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label>Profile Image</label>
                            <input type="file" name="profile_image" id="profile_image" class="form-control"
                                accept="image/*">

                            <div class="mt-3">
                                <img id="image_preview" src="" class="rounded border d-none" width="120">
                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="addLeaderBtn">
                        <span class="btn-text">Save Leader</span>
                        <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

{{-- Edit --}}
<div class="modal fade" id="editLeaderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title text-white">Edit Leader</h5>
            </div>

            <form id="editLeaderForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="edit_id">

                <div class="modal-body">
                    <div class="row">

                        <!-- Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>

                        <!-- Designation -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Designation</label>
                            <input type="text" name="designation" id="edit_designation" class="form-control"
                                required>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="edit_status" class="form-control" required>
                                <option value="0">Active</option>
                                <option value="1">Inactive</option>
                            </select>
                        </div>

                        <!-- Position Order -->

                        <!-- Biography -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Biography</label>
                            <textarea name="biography" id="edit_biography" class="form-control summernote"></textarea>
                        </div>

                        <!-- Profile Image -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Profile Image</label>
                            <input type="file" name="profile_image" id="edit_profile_image" class="form-control" accept="image/*">

                            <div class="mt-2">
                                <img id="old_image_preview" width="100" class="rounded border">
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="submit" class="btn btn-theme" id="updateLeaderBtn">
                        <span class="btn-text">Update Leader</span>
                        <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
