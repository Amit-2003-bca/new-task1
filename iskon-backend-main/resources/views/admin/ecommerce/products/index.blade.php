@extends('admin.layouts.app')
@section('content')

    <div class="d-flex flex-column flex-column-fluid">
        <div class="app-toolbar py-3 py-lg-6">
            <div class="app-container container-xxl d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                       Product List
                    </h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">
                           Product List
                        </li>
                    </ul>
                </div>
                <div class="d-flex align-items-center gap-2 gap-lg-3">
                    @can('products-create')
                        <a href="{{ route('admin.products.create') }}" class="btn  fw-bold btn-primary create_btn">Create New Product</a>
                    @endcan
                    <form action="{{ route('admin.products.export') }}" method="GET" class="text-end">
                             <input type="hidden" name="status" value="{{ request('status') }}">
                            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                            <input type="hidden" name="category_status" value="{{ request('category_status') }}">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-file-export"></i> Export Products
                            </button>
                        </form>
                    
                </div>
                
            </div>
        </div>
        <div class="app-content flex-column-fluid">
            <div class="app-container container-xxl">
                @include('admin.layouts.alert_message')
                <div class="card">
                    
                    <div class="card-body pt-0">
                        
                       
                        <div id="table">
                            
                        <form method="GET" action="{{ route('admin.products.index') }}" 
      class="row g-2 align-items-center mb-3 mt-4">

    {{-- Search --}}
    <div class="col-12 col-sm-6 col-md-3 col-lg-3">
        <input type="text" name="search" id="searchInput" class="form-control"
               placeholder="Search by name" value="{{ request('search') }}">
    </div>

    {{-- Category Filter --}}
    <div class="col-12 col-sm-6 col-md-2 col-lg-2">
        <select name="category_id" class="form-select" onchange="this.form.submit()">
            <option value="">-- Filter by Category --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Category Status --}}
    <div class="col-12 col-sm-6 col-md-2 col-lg-2">
        <select name="category_status" class="form-select" onchange="this.form.submit()">
            <option value="">-- Category Status --</option>
            <option value="active" {{ request('category_status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('category_status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>

    {{-- Product Status --}}
    <div class="col-12 col-sm-6 col-md-2 col-lg-2">
        <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">-- Product Status --</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>

    {{-- Per Page --}}
    <div class="col-6 col-sm-6 col-md-2 col-lg-2">
        <select name="per_page" class="form-select" onchange="this.form.submit()">
            <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
        </select>
    </div>

    {{-- Search Button --}}
    <div class="col-6 col-sm-6 col-md-1 col-lg-1">
        <button type="submit" class="btn btn-primary w-100"><i class="fa fa-search"></i></button>
    </div>
</form>
                            @include('admin.ecommerce.products.table')  {{-- Update this line to point to your products table --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillter() {
            $.ajax({
                type: 'GET',
                url: "{{ route('admin.products.index') }}",  {{-- Update the route to products index --}}
                data: $('#search_form').serialize(),
                success: function(data) {
                    $('#table').html(data)
                }
            });
        }
    </script>

    <script>


function confirmDelete(form_id) {
Swal.fire({
    title: 'Are you sure to delete this data?',
    text: 'All related data to this will be deleted',
    showCancelButton: true,
    confirmButtonColor: '#377dff',
    cancelButtonColor: 'secondary',
    confirmButtonText: 'Yes, Go Ahead!'
}).then((result) => {
    if (result.value) {
        $('#delete_form_' + form_id).submit()
    }
})
return false;
}
</script> 
@endsection
