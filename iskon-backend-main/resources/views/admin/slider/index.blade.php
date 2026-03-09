@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Sliders</h4>
            <a href="{{ route('admin.sliders.create') }}" class="btn btn-theme btn-sm">
                <i class="fas fa-plus text-white"></i> Add New
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="data_tables">
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Title</th>
                            {{-- <th>Description</th>
                            <th>Order</th> --}}
                            <th>Last Updated By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sliders as $key => $slider)
                            <tr id="row-{{ $slider->id }}">
                                <td>{{ $key + 1 }}</td>
                                <td>
                                    @if($slider->image)
                                        <img src="{{ asset('uploads/sliders/'.$slider->image) }}" width="100" class="img-thumbnail" alt="slider">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td>{{ $slider->title ?? '-' }}</td>
                                {{-- <td>{{ Str::limit($slider->description, 50) }}</td> --}}
                                <td>{{ $slider->last_update ?? '' }}</td>
                                {{-- <td>
                                    @if($slider->status == 1)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td> --}}
                                <td>
                                    <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <button type="button" class="btn btn-sm btn-danger deleteSlider" data-id="{{ $slider->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No sliders found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {

    // 🗑️ Delete Slider (with SweetAlert2)
    $(document).on('click', '.deleteSlider', function() {
        let id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('admin/sliders') }}/" + id,
                    method: "DELETE",
                    data: { _token: "{{ csrf_token() }}" },
                    beforeSend: function() {
                        $('#row-'+id).css('opacity', '0.5');
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire('Deleted!', response.message, 'success');
                            $('#row-'+id).fadeOut(500, function() {
                                $(this).remove();
                            });
                        } else {
                            Swal.fire('Error!', 'Something went wrong!', 'error');
                            $('#row-'+id).css('opacity', '1');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Server error occurred!', 'error');
                        $('#row-'+id).css('opacity', '1');
                    }
                });
            }
        });
    });

});
</script>
@endsection
