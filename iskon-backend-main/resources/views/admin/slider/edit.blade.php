@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Edit Slider</h4>
            <a href="{{ route('admin.sliders.index') }}" class="btn btn-secondary btn-sm">Back</a>
        </div>

        <div class="card-body">
            <form id="updateSliderForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $slider->title }}" placeholder="Enter title">
                        <span class="text-danger error-text title_error"></span>
                    </div>

                    {{-- <div class="col-md-6">
                        <label class="form-label">Order</label>
                        <input type="number" name="order" class="form-control" value="{{ $slider->order }}">
                        <span class="text-danger error-text order_error"></span>
                    </div> --}}
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Enter description">{{ $slider->description }}</textarea>
                    <span class="text-danger error-text description_error"></span>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>
                    @if($slider->image)
                        <img src="{{ asset('uploads/sliders/'.$slider->image) }}" id="previewImage" width="150" class="img-thumbnail mb-2">
                    @else
                        <img id="previewImage" width="150" class="img-thumbnail mb-2" style="display:none;">
                    @endif
                    <input type="file" name="image" class="form-control" id="imageInput">
                    <span class="text-danger error-text image_error"></span>
                    <small class="text-danger">
                    Recommended size: 800x550px • Max file size: 2MB
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Button Text (optional)</label>
                    <input type="text" name="btn_text" class="form-control" value="{{ $slider->btn_text }}">
                    <span class="text-danger error-text btn_text_error"></span>
                </div>

                <div class="mb-3">
                    <label class="form-label">Link (optional)</label>
                    <input type="text" name="link" class="form-control" value="{{ $slider->link }}">
                    <span class="text-danger error-text link_error"></span>
                </div>



                {{-- <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1" {{ $slider->status == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ $slider->status == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                    <span class="text-danger error-text status_error"></span>
                </div> --}}

                <div class="text-end">
                    <button type="submit" class="btn btn-theme">
                        <i class="fas fa-save"></i> Update Slider
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>




<script>
$(function() {

    // 🖼️ Image preview on change
    $('#imageInput').on('change', function(e){
        let reader = new FileReader();
        reader.onload = function(e){
            $('#previewImage').attr('src', e.target.result).show();
        }
        reader.readAsDataURL(this.files[0]);
    });

    // 🧩 Update via AJAX
    $('#updateSliderForm').on('submit', function(e){
        e.preventDefault();

        let formData = new FormData(this);
        $('.error-text').text(''); // reset old errors

        $.ajax({
            url: "{{ route('admin.sliders.update', $slider->id) }}",
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $('button[type=submit]').prop('disabled', true).text('Updating...');
            },
            success: function(response) {
                $('button[type=submit]').prop('disabled', false).text('Update Slider');

                if (response.status === 'success') {
                    toastr.success(response.message);
                    window.location.href = "{{ route('admin.sliders.index') }}";
                } else {
                    toastr.error('Something went wrong!');
                }
            },
            error: function(xhr) {
                $('button[type=submit]').prop('disabled', false).text('Update Slider');
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value){
                        $('.' + key + '_error').text(value[0]);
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
