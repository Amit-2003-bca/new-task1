@extends('admin.layouts.app')

@section('content')
    <div class="container mt-5 py-4">
        <h2>Edit Cemetery</h2>
        <form method="POST" action="{{ route('admin.cemeteries.update', $cemetery->id) }}" enctype="multipart/form-data"
            id="cemeteryForm">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">County</label>
                <select name="county_id" class="form-control" required>
                    @foreach ($counties as $county)
                        <option value="{{ $county->id }}" {{ $county->id == $cemetery->county_id ? 'selected' : '' }}>
                            {{ $county->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Cemetery Name</label>
                <input type="text" name="name" class="form-control" value="{{ $cemetery->name }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Short Description</label>
                <textarea name="short_description" id="short_description" class="form-control" rows="2">{{ $cemetery->short_description }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" id="" class="form-control summernote" rows="4">{{ $cemetery->description }}</textarea>
            </div>
            <div class="mb-3">
                <label for="csv_file" class="form-label">Import People CSV</label>
                <input type="file" name="csv_file" id="csv_file" class="form-control" accept=".csv">
            </div>
            <div class="mb-3">
                <input type="text" id="search-person" class="form-control" placeholder="Search by Surname or Name">
            </div>
            <hr>
            <h5>People Records</h5>
            <div>
                <table id="people-table" class="table table-bordered align-middle display">
                    <thead class="table-light">
                        <tr>
                            <th>Surname</th>
                            <th>Name</th>
                            <th>Age</th>
                            <th>Birth Year</th>
                            <th>Death Year</th>
                            <th>Burial Year</th>
                            <th>Image (Supported formats: PNG, JPG, JPEG | Recommended dimensions: 411 x 642 px)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="people-container">
                        @foreach ($people ?? [] as $index => $person)
                            <tr class="person-row">
                                <td><input name="people_data[{{ $index }}][surname]" class="form-control"
                                        value="{{ $person['surname'] }}"></td>
                                <td><input name="people_data[{{ $index }}][name]" class="form-control"
                                        value="{{ $person['name'] }}"></td>
                                <td><input type="number" name="people_data[{{ $index }}][age]" class="form-control"
                                        value="{{ isset($person['age']) && $person['age'] !== '' ? $person['age'] : 0 }}"
                                        min="0" step="1"></td>
                                <td><input name="people_data[{{ $index }}][birth_year]" type="number"
                                        class="form-control" value="{{ $person['birth_year'] }}" min="1"></td>
                                <td><input name="people_data[{{ $index }}][death_year]" type="number"
                                        class="form-control" value="{{ $person['death_year'] }}" min="1"></td>
                                <td><input name="people_data[{{ $index }}][burial_year]" type="number"
                                        class="form-control" value="{{ $person['burial_year'] }}" min="1"></td>
                                <td>
                                    <input type="file" name="people_data[{{ $index }}][images][]"
                                        class="form-control mb-2" multiple>
                                    <div class="preview-images d-flex flex-wrap gap-2 mt-2"
                                        id="preview-images-{{ $index }}"></div>

                                    @if (!empty($person['images']) && is_array($person['images']))
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach ($person['images'] as $img)
                                                <div style="position: relative; display: inline-block;">
                                                    <img src="{{ asset($img) }}" alt="Image"
                                                        style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #ccc;">
                                                    <input type="hidden"
                                                        name="people_data[{{ $index }}][existing_images][]"
                                                        value="{{ $img }}">
                                                    <button type="button" class="remove-image-btn btn btn-sm btn-danger"
                                                        style="position: absolute; top: 0; right: 0;"
                                                        data-image="{{ $img }}">×</button>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-danger remove-btn">×</button>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
                <div id="pagination-controls" class="mt-3 text-center"></div>
                <button type="button" class="btn btn-secondary my-2" id="add-person">+ Add Person</button>

                <div>
                    <button class="btn btn-primary mt-3" type="submit">Update Cemetery</button>
                    <a href="{{ url('admin/cemeteries') }}?{{ http_build_query(request()->query()) }}"
                        class="btn text-white mt-3" style="background-color: rgb(47, 47, 122)"><- Back</a>
                </div>
        </form>

    </div>

    <script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#short_description')).catch(console.error);
        ClassicEditor.create(document.querySelector('#description')).catch(console.error);

        let personIndex = {{ count($cemetery->people_data ?? []) }};
        document.getElementById('add-person').addEventListener('click', function() {
            const container = document.getElementById('people-container');
            const row = document.createElement('tr');
            row.className = 'person-row align-middle';
            row.innerHTML = `
        <td><input name="people_data[${personIndex}][surname]" class="form-control" placeholder="Surname"></td>
        <td><input name="people_data[${personIndex}][name]" class="form-control" placeholder="Name"></td>
        <td><input name="people_data[${personIndex}][age]" type="number" class="form-control" placeholder="Age" min="1"></td>
        <td><input name="people_data[${personIndex}][birth_year]" type="number" class="form-control" placeholder="Birth Year" min="1"></td>
        <td><input name="people_data[${personIndex}][death_year]" type="number" class="form-control" placeholder="Death Year" min="1"></td>
        <td><input name="people_data[${personIndex}][burial_year]" type="number" class="form-control" placeholder="Burial Year" min="1"></td>
        <td>
            <input type="file" name="people_data[${personIndex}][images][]" class="form-control image-input" data-index="${personIndex}" multiple>
            <div class="preview-images mt-2 d-flex flex-wrap gap-2" id="preview-images-${personIndex}"></div>
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-outline-danger remove-btn">×</button>
        </td>
    `;
            container.appendChild(row);
            personIndex++;
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-btn')) {
                e.target.closest('.person-row').remove();
            }
        });
    </script>
    <script>
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-image-btn')) {
                const imageDiv = e.target.closest('div');
                imageDiv.remove();
            }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.image-input').forEach(function(input) {
                input.addEventListener('change', function(event) {
                    const index = this.dataset.index;
                    const previewContainer = document.getElementById('preview-images-' + index);
                    previewContainer.innerHTML = ''; // clear old previews

                    Array.from(event.target.files).forEach(file => {
                        if (file && file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const img = document.createElement('img');
                                img.src = e.target.result;
                                img.style.width = '70px';
                                img.style.height = '70px';
                                img.style.objectFit = 'cover';
                                img.style.border = '1px solid #ccc';
                                img.style.borderRadius = '4px';
                                previewContainer.appendChild(img);
                            };
                            reader.readAsDataURL(file);
                        }
                    });
                });
            });
        });
    </script>
    <script>
        // Remove person
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-btn')) {
                e.target.closest('.person-row').remove();
            }

            if (e.target.classList.contains('remove-image-btn')) {
                const div = e.target.closest('div');
                div.remove(); // Remove image preview & hidden input
            }
        });

        // Preview new images
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('image-input')) {
                const index = e.target.dataset.index;
                const previewContainer = document.getElementById(`preview-images-${index}`);
                previewContainer.innerHTML = '';

                Array.from(e.target.files).forEach(file => {
                    if (file && file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(evt) {
                            const img = document.createElement('img');
                            img.src = evt.target.result;
                            img.style.width = '70px';
                            img.style.height = '70px';
                            img.style.objectFit = 'cover';
                            img.style.border = '1px solid #ccc';
                            img.style.borderRadius = '4px';
                            img.classList.add('me-2');
                            previewContainer.appendChild(img);
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rowsPerPage = 15;
            const table = document.getElementById("people-table");
            const rows = table.querySelectorAll("tbody .person-row");
            const totalRows = rows.length;
            const pageCount = Math.ceil(totalRows / rowsPerPage);
            let currentPage = 1;

            function showPage(page) {
                const start = (page - 1) * rowsPerPage;
                const end = start + rowsPerPage;

                rows.forEach((row, index) => {
                    row.style.display = index >= start && index < end ? '' : 'none';
                });

                const pagination = document.getElementById("pagination-controls");
                pagination.innerHTML = '';

                // Agar koi record hi nahi hai to pagination bilkul mat dikhana
                if (totalRows === 0) {
                    pagination.style.display = 'none';
                    return;
                } else {
                    pagination.style.display = 'block';
                }

                const prevBtn = document.createElement("button");
                prevBtn.textContent = "« Previous";
                prevBtn.className = "btn btn-sm btn-outline-primary mx-1";
                prevBtn.disabled = page === 1;
                prevBtn.addEventListener("click", () => {
                    if (currentPage > 1) {
                        currentPage--;
                        showPage(currentPage);
                    }
                });
                pagination.appendChild(prevBtn);

                const nextBtn = document.createElement("button");
                nextBtn.textContent = "Next »";
                nextBtn.className = "btn btn-sm btn-outline-primary mx-1";
                nextBtn.disabled = page === pageCount;
                nextBtn.addEventListener("click", () => {
                    if (currentPage < pageCount) {
                        currentPage++;
                        showPage(currentPage);
                    }
                });
                pagination.appendChild(nextBtn);

                // Optional: show "Page X of Y"
                const info = document.createElement("span");
                info.textContent = ` Page ${page} of ${pageCount} `;
                info.className = "mx-2 text-muted";
                pagination.insertBefore(info, nextBtn);
            }

            // Agar ek hi page hai to bhi pagination buttons disable ho jayein
            if (pageCount <= 1) {
                document.getElementById("pagination-controls").style.display = (totalRows > 0 ? 'block' : 'none');
            }

            showPage(currentPage);
        });
    </script>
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

            $(document).on('click', '.note-modal .close, .note-modal .btn[data-dismiss="modal"]', function() {
                $(this).closest('.modal').modal('hide');
            });

            // Force link to open in new tab
            $('#summernote').on('summernote.linkDialog.show', function() {
                setTimeout(function() {
                    $('.note-link-target').prop('checked', true);
                }, 300);
            });
        });
    </script>
    <script>
        document.getElementById('cemeteryForm').addEventListener('submit', function() {
            const btn = this.querySelector('[type="submit"]');
            btn.disabled = true;
            btn.textContent = 'Updating... Please wait...';
        });
    </script>
@endsection
