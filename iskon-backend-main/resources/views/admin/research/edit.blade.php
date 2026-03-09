@extends('admin.layouts.app')
@section('content')
    <div class="d-flex flex-column flex-column-fluid">
        <div class="app-toolbar py-3 py-lg-6">
            <div class="app-container container-xxl d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                        @isset($page_title)
                            {{ $page_title }}
                        @endisset
                    </h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('admin.business-categories.index') }}"
                                class="text-muted text-hover-primary">Research List</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">
                            @isset($page_title)
                                {{ $page_title }}
                            @endisset
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="app-content flex-column-fluid">
            <div class="app-container container-xxl">
                <form id="edit-research-form" action="{{ route('admin.researchs.update', $research->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-10 fv-row">
                        <label class="required form-label">Title</label>
                        <input type="text" name="title" class="form-control mb-2" placeholder="Title..."
                            value="{{ $research->title }}" required>
                    </div>

                    <div class="mb-10 fv-row">
                        <label class="form-label">Link</label>
                        <input type="text" name="link" class="form-control mb-2" placeholder="Link..."
                            value="{{ $research->link }}">
                    </div>

                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control summernote">{{ $research->description }}</textarea>
                    </div>

                    <div class="mt-2">
                        <select class="form-select mb-2" name="status">
                            <option value="0" {{ $research->status == 0 ? 'selected' : '' }}>Active</option>
                            <option value="1" {{ $research->status == 1 ? 'selected' : '' }}>Deactive</option>
                        </select>

                    </div>

                    <div class="mt-5">
                        <button type="submit" class="btn btn-primary" id="saveBtn">
                            <span class="spinner-border spinner-border-sm me-2 d-none" role="status" id="loader"></span>
                            Update</button>
                            <a href="{{ url('admin/researchs') }}" class="btn text-white"
                                style="background-color: rgb(47, 47, 122)"><- Back</a>
                              
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 200, // Increase editor height
                placeholder: 'Write your content here...',
                tabsize: 2,
                focus: true,

                // Full toolbar with all functionalities
                toolbar: [
                    ['style', ['style']], // Heading styles
                    ['font', ['bold', 'italic', 'underline', 'strikethrough', 'superscript',
                        'subscript', 'clear'
                    ]], // Font styles
                    ['fontname', ['fontname']], // Font selection
                    ['fontsize', ['fontsize']], // Font size
                    ['color', ['color']], // Text color
                    ['para', ['ul', 'ol', 'paragraph']], // Lists & paragraph settings
                    ['height', ['height']], // Line height
                    ['table', ['table']], // Insert tables
                    ['insert', ['link', 'picture']], // Media: link, image, video
                    ['view', ['fullscreen', 'codeview', 'help']], // Fullscreen, HTML view, and help
                    ['history', ['undo', 'redo']] // Undo/Redo
                ],

                // Image upload restrictions (optional)
                callbacks: {
                    onImageUpload: function(files) {
                        if (files[0].size > 1024 * 1024) { // 1MB limit
                            alert('Image size should be less than 1MB');
                            return;
                        }
                        // You can implement an AJAX image upload function here
                    }
                }
            });

            $('#edit-research-form').on('submit', function(e) {
                e.preventDefault(); // prevent normal form submit

                var form = $(this);
                var saveBtn = $('#saveBtn');
                var loader = $('#loader');

                // Disable button & show loader
                saveBtn.prop('disabled', true);
                loader.removeClass('d-none');

                var formData = new FormData(this);
                formData.set('description', $('.summernote').summernote('code'));

                $.ajax({
                    url: form.attr('action'),
                    type: form.attr('method'),
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // Enable button & hide loader
                        saveBtn.prop('disabled', false);
                        loader.addClass('d-none');

                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: 'Research updated successfully!',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href =
                                        "{{ url('admin/researchs') }}";
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Something went wrong!',
                            });
                        }
                    },
                    error: function(xhr) {
                        // Enable button & hide loader
                        saveBtn.prop('disabled', false);
                        loader.addClass('d-none');

                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors;
                            var errorMsg = '';
                            $.each(errors, function(key, value) {
                                errorMsg += value + '\n';
                            });
                            Swal.fire({
                                icon: 'warning',
                                title: 'Validation Error',
                                text: errorMsg,
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Please try again later!',
                            });
                        }
                    }
                });
            });

        });
    </script>
@endsection
