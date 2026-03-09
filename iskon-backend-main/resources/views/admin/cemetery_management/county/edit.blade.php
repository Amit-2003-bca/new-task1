@extends('admin.layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8">
            <div class="card shadow-lg rounded-4">
                <div class="card-header bg-primary text-white rounded-top-4">
                   
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('admin.county.update', $county->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
						 @method('PUT')
                        {{-- County Name --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold" for="name">County Name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" value="{{$county->name}}" class="form-control form-control-lg" placeholder="Enter county name..." required>
                        </div>

                        {{-- Submit Button --}}
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i> Update County
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card-footer text-muted text-center small">
                    <a href="{{ route('admin.county.index') }}" class="text-primary text-decoration-underline">
                        ← Back to County List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
