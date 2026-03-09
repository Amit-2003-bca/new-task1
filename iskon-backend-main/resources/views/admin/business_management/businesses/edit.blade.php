@extends('admin.layouts.app')
@section('content')
    <style>
        .lbl-eventMedia {
            background: #F3F6F8;
            border-radius: 6px;
            padding: 30px 10px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            min-height: 150px;
            margin-top: 30px;
        }

        .lbl-eventMedia::before {
            content: '';
            position: absolute;
            width: 94%;
            height: 90%;
            z-index: 0;
            border: 1px dashed #3595F6;
            margin: 0 auto;
            left: 3.2%;
            top: 5%;
            border-radius: 6px;
        }

        .lbl-eventMedia>span {
            display: block;
            margin-top: 15px;
            font-family: 'Inter';
            font-style: normal;
            font-weight: 500;
            font-size: 14px;
            line-height: 17px;
            text-align: center;
            color: #7E8299;
        }

        .lbl-eventMedia>span b {
            color: #2A78C5;
        }

        .lbl-eventMedia .eventMedia {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
        }
    </style>


    <div class="d-flex flex-column flex-column-fluid">

        <!--begin::Toolbar-->
        <div class="custom-app-toolbar">
            <div class="left">
                <p>
                    @isset($page_title)
                        {{ $page_title }}
                    @endisset
                </p>
                <ul>
                    <li>
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                    </li>
                    <li>
                        <a href="#">Add Business</a>
                    </li>
                </ul>
            </div>

        </div>
        <!--end::Toolbar-->

        <div class="app-content flex-column-fluid">
            <div class="app-container container-xxl">
                <form id="form01"
      class="form d-flex flex-column flex-lg-row"
      action="{{ isset($business) ? route('admin.businesses.update', $business->id) : route('admin.businesses.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @if(isset($business))
        @method('PUT')
    @endif

    <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
        <div class="card card-flush py-4">
            <div class="card-header">
                <div class="card-title">
                    <h2>{{ isset($business) ? 'Edit Business' : 'Add Business' }}</h2>
                </div>
            </div>

            <div class="card-body pt-0">
                <!-- Title -->
                <div class="mb-10">
                    <label class="required form-label">Business Title</label>
                    <input type="text" name="title"
                           class="form-control form-control11 mb-2"
                           value="{{ old('title', $business->title ?? '') }}"
                           placeholder="Business Title" required>
                </div>

                <!-- Description -->
                <div class="mb-10">
                    <label class="form-label">Description</label>
                    <textarea class="form-control11 form-control" id="editor2" name="description">{{ old('description', $business->description ?? '') }}</textarea>
                </div>

                <!-- Link -->
                <div class="mb-10">
                    <label class="form-label">Business Link</label>
                    <input type="text" name="link"
                           class="form-control title_can form-control11 mb-2"
                           value="{{ old('link', $business->link ?? '') }}"
                           placeholder="Business Link">
                </div>

                <!-- Category -->
                <div class="mb-10">
                    <label class="form-label">Business Category</label>
                    <select name="category_id" class="form-select form-select-solid" data-control="select2" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ old('category_id', $business->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status -->
                <div class="mb-10">
                    <label class="form-label">Status</label>
                    <select class="form-select mb-2" name="is_active" data-control="select2">
                        <option value="1" {{ old('is_active', $business->is_active ?? '') == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active', $business->is_active ?? '') == 0 ? 'selected' : '' }}>Deactive</option>
                    </select>
                </div>

                <!-- SEO Title -->
                <div class="mb-10">
                    <label class="form-label">SEO Title</label>
                    <input type="text" name="seo_title"
                           class="form-control mb-2 form-control11"
                           value="{{ old('seo_title', $business->seo_title ?? '') }}"
                           placeholder="SEO Title">
                </div>

                <!-- SEO Description -->
                <div class="mb-10">
                    <label class="form-label">SEO Description</label>
                    <textarea name="seo_description"
                              class="form-control mb-2 form-control11"
                              rows="4"
                              placeholder="SEO Description">{{ old('seo_description', $business->seo_description ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="d-flex justify-content-end gap-5 mb-20">
            <button type="submit" class="btn btn-primary">
                {{ isset($business) ? 'Update Business' : 'Create Business' }}
            </button>
            <a href="{{url('admin/businesses')}}" class="btn text-white" style="background-color: rgb(47, 47, 122)"><- Back</a>
        </div>
    </div>
</form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@eonasdan/tempus-dominus@6.7.11/dist/js/tempus-dominus.min.js"
        crossorigin="anonymous"></script>
    <script>
        async function validate(e, id) {
            console.log(e.value);
            let resp = await fetch(`https://fcdev.madfishdev.com/admin/validate-event?title=${e.value}`);
            let data = await resp.json();
            // console.log(data);
            if (!data) {
                document.getElementById(id).classList.remove('none');
            } else {
                if (!document.getElementById(id).classList.contains('none')) {
                    document.getElementById(id).classList.add('none');
                }
            }
        }

        function showDateDiv() {
            var val = $('#single_day').prop('checked');
            if (val) {
                $('.single_day').removeClass('d-none')
                $('.multiple_day').addClass('d-none')
            } else {
                $('.single_day').addClass('d-none')
                $('.multiple_day').removeClass('d-none')
            }
        }

        function showTimeDiv() {
            var val = $('#all_day').prop('checked');
            if (val) {
                $('.all_day').addClass('d-none')
            } else {
                $('.all_day').removeClass('d-none')
            }
        }
    </script>


    <script>
        const addType = () => {
            let str = `<div class="row align-items-center">
            <div class="col-md-4 mb-10">
                <label class="required form-label">Types of Ticket</label>
                <input type="text" name="tickettype[]" class="form-control form-control11 mb-2 type-ticket" placeholder="Type ticket" required>
                <!-- <div class="text-muted fs-7">Set the Number of Ticket.</div> -->
            </div>
            
            <div class="col-md-3 mb-10">
                <label class="required form-label">Ticket Price</label>
                <input type="number" name="ticket_price[]" class="form-control form-control11 mb-2 type-ticket-price" placeholder="Ticket Price" required>
            </div>

            <div class="col-md-1 mb-10 mt-4 cursor-pointer" onclick="closeType(this)">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M19.3337 2.54669L17.4537 0.666687L10.0003 8.12002L2.54699 0.666687L0.666992 2.54669L8.12033 10L0.666992 17.4534L2.54699 19.3334L10.0003 11.88L17.4537 19.3334L19.3337 17.4534L11.8803 10L19.3337 2.54669Z"
                        fill="#5E6278" />
                </svg>
            </div>
        </div>`;

            let nc = document.createElement('div');
            nc.innerHTML = str;

            document.getElementById('type-0').appendChild(nc);
        };

        const closeType = (e) => {
            // console.log(e);
            e.parentNode.remove();
        };

        const files = $("#eventMedia");
        const fileList = $(".mediaFileList ul");

        function getFileData() {
            var input = document.getElementById('eventMedia');
            var children = "";
            for (var i = 0; i < input.files.length; ++i) {

                children += '<li> <img src="' + window.URL.createObjectURL(input.files[i]) + '" alt="' + input.files.item(i)
                    .name + '" title="' + input.files.item(i).name + '" /><button type="button" class="rm-img-btn" onclick="removeFile(this)" ><span aria-hidden="true">×</span></button></li>';
            }
            fileList.append( children );
        }

        files.change(function() {
            const maxAllowedSize = 10 * 1024 * 1024;
            const fileValue = $(this).val();
            if (fileValue != "") {
                const idxDot = fileValue.lastIndexOf(".") + 1;
                const extFile = fileValue.substr(idxDot, fileValue.length).toLowerCase();
                if (extFile == "jpg" || extFile == "jpeg" || extFile == "png") {
                    const imageSize = $(this).prop('files')[0]?.size;
                    const fileName = $(this).prop('files')[0]?.name;
                    if (imageSize <= maxAllowedSize) {
                        getFileData();
                    } else {
                        fileList.html('');
                        files.val('')
                        alert("Too big of a file. Uploads must be under 3 MB in size.")
                        return false;
                    }
                } else {
                    fileList.html('');
                    files.val('')
                    alert("Only images & documents files are allowed!")
                    return false;
                }
            } else {
                fileList.html('');
                files.val('')
            }
        });
		
			$(".rm-img-btn").on("click",function(){
			$(this).parent("li").remove();
		});
		function removeFile(e){
			console.log("fire");
			$(e).parent("li").remove();
		}
    </script>
    
<script src="https://cdn.ckeditor.com/ckeditor5/34.2.0/classic/ckeditor.js"></script>
    <!-- Summernote JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.js"></script>
    <script>
  $(document).ready(function() {
    $('#editor2, #editor3 , #editor4').summernote({
      height: 300,   // set editor height
      placeholder: 'Write your content here...',
      toolbar: [
        // customize toolbar if needed
        ['style', ['style']],
        ['font', ['bold', 'italic', 'underline', 'clear']],
        ['fontname', ['fontname']],
        ['color', ['color']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['insert', ['link', 'picture', 'video']],
        ['view', ['fullscreen', 'codeview', 'help']]
      ]
    });
  });
</script>
    <script>
        ClassicEditor
            .create(document.querySelector('#editor'),{
            removePlugins: ['CKFinderUploadAdapter', 'CKFinder', 'EasyImage', 'Image', 'ImageCaption', 'ImageStyle', 'ImageToolbar', 'ImageUpload', 'MediaEmbed'],
        })
            .then(editor => {
                console.log(editor);
            })
            .catch(error => {
                console.error(error);
            });
    </script>
    <script>
        new tempusDominus.TempusDominus(document.getElementById("kt_td_picker_localization"), {
            localization: {
                locale: "day",
                startOfTheWeek: 1,
                format: "dd/MM/yyyy"
            }
        });
        new tempusDominus.TempusDominus(document.getElementById("kt_td_picker_localization1"), {
            localization: {
                locale: "day",
                startOfTheWeek: 1,
                format: "dd/MM/yyyy"
            }
        });
        new tempusDominus.TempusDominus(document.getElementById("kt_td_picker_localization2"), {
            localization: {
                locale: "day",
                startOfTheWeek: 1,
                format: "dd/MM/yyyy"
            }
        });
    </script>
@endsection
