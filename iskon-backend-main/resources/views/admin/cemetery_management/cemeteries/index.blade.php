@extends('admin.layouts.app')

@section('content')
    <div class="container mt-5">
        <h2 class="mb-4">Cemeteries List</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif



        <div class="d-flex align-items-center gap-2 gap-lg-3">
            @can('cemeteries-create')
                <a href="{{ route('admin.cemeteries.create') }}" class="btn btn-sm fw-bold text-white align-items-end"
                    style="background-color:#AB0635">+ Add Cemetery</a>
            @endcan
        </div>
        <div class="table-responsive">
            <div class="mb-4">
                <form action="{{ route('admin.cemeteries.index') }}" method="GET" class="form-inline row g-2 mt-2">

                    {{-- County Filter --}}
                    <div class="col-md-3">
                        <select name="county_id" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Select County --</option>
                            @foreach ($counties as $county)
                                <option value="{{ $county->id }}"
                                    {{ request('county_id') == $county->id ? 'selected' : '' }}>
                                    {{ $county->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Cemetery Name Search --}}
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Search Cemetery Name..."
                            value="{{ request('search') }}" onkeypress="if(event.key === 'Enter'){this.form.submit();}">
                    </div>

                    {{-- Per Page Dropdown --}}
                    <div class="col-md-2">
                        <select name="per_page" class="form-control" onchange="this.form.submit()">
                            @foreach ([10, 25, 50, 100] as $size)
                                <option value="{{ $size }}"
                                    {{ request('per_page', 10) == $size ? 'selected' : '' }}>
                                    Show {{ $size }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Search Button (optional) --}}
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success">Search</button>
                        <a href="{{ route('admin.cemeteries.index') }}" class="btn  btn-primary">Reset</a>
                    </div>
                </form>
            </div>
            <table id="" class="table table-hover table-bordered table-striped align-middle fs-6 gy-5">
                <thead class="table-dark text-center">
                    <tr>
                        <th class="text-center">No.</th>
                        <th class="text-center">Cemetery Name</th>
                        <th class="text-center">County</th>
                        <th class="text-center">Short Description</th>
                        <th>Total People</th>
                        <th class="text-center">Last Updated By</th>
                        @canany(['cemeteries-edit', 'cemeteries-delete'])
                            <th class="text-center">Actions</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody class="text-center">
                    @forelse($cemeteries as $key => $cemetery)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $cemetery->name }}</td>
                            <td>{{ $cemetery->county->name ?? 'N/A' }}</td>
                            <td>{!! Str::limit(strip_tags($cemetery->short_description), 50) !!}</td>
                            <td>{{ is_array($cemetery->people_data) ? count($cemetery->people_data) : 0 }}</td>
                            <td>{{ $cemetery->last_update ?? ' ' }}</td>
                            @canany(['cemeteries-edit', 'cemeteries-delete'])
                                <td class="text-center">
                                    <div class="dropdown">
                                        <svg id="self_car_{{ $key }}"
                                            class="dropdown-toggle outline-none cursor-pointer" width="30" height="30"
                                            viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"
                                            data-toggle="dropdown" aria-expanded="false" aria-haspopup="true">
                                            <circle cx="15" cy="15" r="14.5" fill="white" stroke="#E1E3EA" />
                                            <path
                                                d="M10.9993 13.6667C10.266 13.6667 9.66602 14.2667 9.66602 15C9.66602 15.7333 10.266 16.3333 10.9993 16.3333C11.7327 16.3333 12.3327 15.7333 12.3327 15C12.3327 14.2667 11.7327 13.6667 10.9993 13.6667ZM18.9993 13.6667C18.266 13.6667 17.666 14.2667 17.666 15C17.666 15.7333 18.266 16.3333 18.9993 16.3333C19.7327 16.3333 20.3327 15.7333 20.3327 15C20.3327 14.2667 19.7327 13.6667 18.9993 13.6667ZM14.9993 13.6667C14.266 13.6667 13.666 14.2667 13.666 15C13.666 15.7333 14.266 16.3333 14.9993 16.3333C15.7327 16.3333 16.3327 15.7333 16.3327 15C16.3327 14.2667 15.7327 13.6667 14.9993 13.6667Z"
                                                fill="#5E6278" />
                                        </svg>

                                        <div class="dropdown-more-details menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4 mt-10 new-dp1 dropdown-menu"
                                            id="sey_{{ $key }}" aria-labelledby="self_car_{{ $key }}">
                                            <div class="menu-item px-3">
                                                @can('cemeteries-edit')
                                                    <a href="{{ route('admin.cemeteries.edit', $cemetery->id) }}?{{ http_build_query(request()->query()) }}"
                                                        class="menu-link px-3">
                                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M11.7147 7.51667L12.4814 8.28333L4.93138 15.8333H4.16471V15.0667L11.7147 7.51667ZM14.7147 2.5C14.5064 2.5 14.2897 2.58333 14.1314 2.74167L12.6064 4.26667L15.7314 7.39167L17.2564 5.86667C17.5814 5.54167 17.5814 5.01667 17.2564 4.69167L15.3064 2.74167C15.1397 2.575 14.9314 2.5 14.7147 2.5ZM11.7147 5.15833L2.49805 14.375V17.5H5.62305L14.8397 8.28333L11.7147 5.15833Z"
                                                                fill="#5E6278" />
                                                        </svg>
                                                        Edit
                                                    </a>
                                                @endcan
                                                @can('cemeteries-delete')
                                                    <a class="menu-link px-3" onclick="confirmDelete({{ $cemetery->id }})">
                                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M13.3337 7.5V15.8333H6.66699V7.5H13.3337ZM12.0837 2.5H7.91699L7.08366 3.33333H4.16699V5H15.8337V3.33333H12.917L12.0837 2.5ZM15.0003 5.83333H5.00033V15.8333C5.00033 16.75 5.75033 17.5 6.66699 17.5H13.3337C14.2503 17.5 15.0003 16.75 15.0003 15.8333V5.83333Z"
                                                                fill="#5E6278" />
                                                        </svg>
                                                        Delete
                                                    </a>
                                                @endcan
                                                <form action="{{ route('admin.cemeteries.destroy', $cemetery->id) }}"
                                                    id="delete_form_{{ $cemetery->id }}" method="POST">
                                                    @method('DELETE')
                                                    @csrf
                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                </td>
                            @endcan
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No cemeteries found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>


            <div class="d-flex justify-content-between mt-2">
                <div>
                    Showing {{ $cemeteries->firstItem() }} to {{ $cemeteries->lastItem() }} of
                    {{ $cemeteries->total() }} entries
                </div>
                <div>
                    {{ $cemeteries->links() }}
                </div>
            </div>
        </div>
    </div>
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
