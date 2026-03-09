@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4>Add New Slider</h4>
        </div>
        <div class="card-body">
            <form id="sliderForm" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control">
                    <span class="text-danger error-text title_error"></span>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"></textarea>
                    <span class="text-danger error-text description_error"></span>
                </div>

                <div class="mb-3">
                    <label class="form-label">Image <span class="text-danger">*</span></label>
                    <input type="file" name="image" class="form-control" accept="image/*" id="imageInput">
                    

                    <!-- Preview area -->
                    <div class="mt-3" id="imagePreview" style="display:none;">
                        <p class="fw-bold">Preview:</p>
                        <img src="" id="previewImg" alt="Preview" class="img-thumbnail" style="max-width: 250px;">
                    </div>
                    <small class="text-danger">
                    Recommended size: 800x550px • Max file size: 2MB
                    </small><br>
                    <span class="text-danger error-text image_error"></span>
                </div>

                <div class="mb-3">
                    <label class="form-label">Button Text (optional)</label>
                    <input type="text" name="btn_text" class="form-control">
                    <span class="text-danger error-text btn_text_error"></span>
                </div>

                <div class="mb-3">
                    <label class="form-label">Link (optional)</label>
                    <input type="text" name="link" class="form-control">
                    <span class="text-danger error-text link_error"></span>
                </div>

                {{-- <div class="mb-3">
                    <label class="form-label">Order</label>
                    <input type="number" name="order" class="form-control" value="0">
                    <span class="text-danger error-text order_error"></span>
                </div> --}}

                {{-- <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div> --}}

                <button type="submit" class="btn btn-theme"><i class="fas fa-save"></i>Save Slider</button>
                <a href="{{ route('admin.sliders.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>


<script>
$(function() {

    // 🖼 Image Preview
    $('#imageInput').on('change', function(e) {
        let file = e.target.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function(event) {
                $('#imagePreview').show();
                $('#previewImg').attr('src', event.target.result);
            }
            reader.readAsDataURL(file);
        } else {
            $('#imagePreview').hide();
            $('#previewImg').attr('src', '');
        }
    });

    // 💾 AJAX Submit
    $('#sliderForm').on('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);

        $('span.error-text').text('');

        $.ajax({
            url: "{{ route('admin.sliders.store') }}",
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $('button[type="submit"]').prop('disabled', true).text('Saving...');
            },
            success: function(response) {
                $('button[type="submit"]').prop('disabled', false).text('Save Slider');

                if (response.status === 'success') {
                    toastr.success(response.message);
                    window.location.href = "{{ route('admin.sliders.index') }}";
                    $('#sliderForm')[0].reset();
                    $('#imagePreview').hide();
                    $('#previewImg').attr('src', '');
                } else {
                    toastr.error('Something went wrong!');
                }
            },
            error: function(response) {
                $('button[type="submit"]').prop('disabled', false).text('Save Slider');
                if (response.status === 422) {
                    let errors = response.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        $('span.' + key + '_error').text(value[0]);
                    });
                } else {
                    toastr.error('Server error occurred!');
                }
            }
        });
    });
});
</script>
@endsection
