@extends('admin.layouts.app')

@section('content')
<div class="d-flex flex-column flex-column-fluid">
    <div class="app-toolbar py-3 py-lg-6">
        <div class="app-container container-xxl d-flex flex-stack">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                    Edit Business Category
                </h1>
                <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <span class="bullet bg-gray-400 w-5px h-2px"></span>
                    </li>
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('admin.business-categories.index') }}" class="text-muted text-hover-primary">Business Category List</a>
                    </li>
                    <li class="breadcrumb-item">
                        <span class="bullet bg-gray-400 w-5px h-2px"></span>
                    </li>
                    <li class="breadcrumb-item text-muted">Edit Category</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="app-content flex-column-fluid">
        <div class="app-container container-xxl">
            <form action="{{ route('admin.business-categories.update', $category->id) }}"
                  class="form d-flex flex-column flex-lg-row"
                  enctype="multipart/form-data" method="POST">
                @csrf
                @method('PUT')

                <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">
                    <div class="card card-flush py-4">
                        <div class="card-header">
                            <div class="card-title"><h2>Status</h2></div>
                            <div class="card-toolbar">
                                <div class="rounded-circle {{ $category->is_active ? 'bg-success' : 'bg-danger' }} w-15px h-15px"></div>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <select class="form-select mb-2" name="is_active" data-control="select2"
                                    data-hide-search="true" data-placeholder="Select an option">
                                <option value="1" {{ $category->is_active ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ !$category->is_active ? 'selected' : '' }}>Deactive</option>
                            </select>
                            <div class="text-muted fs-7">Set the category status.</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                    <div class="tab-content">
                        <div class="tab-pane fade show active">
                            <div class="d-flex flex-column gap-7 gap-lg-10">
                                <div class="card card-flush py-4">
                                    <div class="card-body pt-0">
                                        <!-- Category Name -->
                                        <div class="mb-10 fv-row">
                                            <label class="required form-label">Category Name</label>
                                            <input type="text" name="name" class="form-control mb-2"
                                                   value="{{ old('name', $category->name) }}"
                                                   placeholder="Category Name..." required>
                                            <div class="fs-7" style="color:red">A category name is required and recommended to be unique.</div>
                                        </div>

                                        <!-- SEO Title -->
                                        <div class="mb-10 fv-row">
                                            <label class="form-label">Seo Title</label>
                                            <input type="text" name="seo_title" class="form-control mb-2"
                                                   value="{{ old('seo_title', $category->seo_title) }}"
                                                   placeholder="Seo Title...">
                                        </div>

                                        <!-- SEO Description -->
                                        <div>
                                            <label class="form-label">Seo Description</label>
                                            <textarea name="seo_description"
                                                      class="form-control"
                                                      placeholder="Seo Description...">{{ old('seo_description', $category->seo_description) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div >
                        <button type="submit" class="btn btn-primary">
                            <span class="indicator-label">Update</span>
                        </button>
                        <a href="{{url('admin/business-categories')}}" class="btn text-white" style="background-color: rgb(47, 47, 122)"><- Back</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
