<x-admin>
    @section('title', 'Enquiries')
    <div class="card canting">
        <div class="card-header">
            <h3 class="card-title cd_tit">Enquiry Table</h3>
            <!-- <div class="card-tools"><a href="{{ route('admin.enquiry.create') }}" class="btn btn-sm btn-primary">Add</a></div> -->
        </div>
        <div class="card-body">
            <div class="row">
            <div class="col-md-3">
            <select name="status" id="status" class="form-control" required>
            <option value="">Show All</option>
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>
    </div>
        <div class="col-md-9"></div>
        </div>
            <table class="table table-striped" id="enquiryTable">
                <thead>
                    <tr>
                        <th>Id</th>
                        <!--<th>Website Address</th>-->
                        <th>Website Url</th>
                        <!--<th>Location</th>-->
                        <!--<th>Created</th>-->
                        <th>Date</th>
                        
                        <th>Username</th>
                        <th>Email</th>
                        <th>Ip Address</th>
                        <!--<th>Statu</th>-->
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                        <tr>
                            <!-- <td>{{ $item->id }}</td> -->
                            <td>{{ $loop->iteration }}</td>
                            <!--<td>{{ $item->name }}</td>-->
                            <td>{{ $item->url }}</td>
                            <!--<td>{{ $item->location }}</td>-->
                            <td>{{ $item->created_at }}</td>
                           
                            <td>{{ $item->user ? $item->user->name : 'No User' }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->ip}}</td>
                            <!--<td>{{ $item->status == 1 ? 'Active User' : 'Lead' }}</td>-->
                            <td>
                                <div style="display:flex; align-items:center; gap:8px;">
                                <form action="{{ route('admin.enquiry.destroy', encrypt($item->id)) }}" method="POST"
                                    onsubmit="return confirm('Are sure want to delete?')">
                                    @method('DELETE')
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger"><img width="20" height="20" src="https://res.cloudinary.com/dgif730br/image/upload/v1736319123/bin_qtgipj.png" alt="cloudinary"/></button>
                                </form>
                                <img width="25" height="25" src="https://res.cloudinary.com/dgif730br/image/upload/v1736318829/block_yboghh.png" alt="block"/>
                                <img width="25" height="25" src="https://res.cloudinary.com/dgif730br/image/upload/v1736318672/email_tuyqqf.png" alt="block"/>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @section('js')

    <script>
    $(document).ready(function() {
        $('#enquiryTable').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
        });

    $('#status').change(function() {
    var status = $(this).val();

    alert(status);
    $.ajax({
    url: '{{ route("admin.enquiry.filter") }}',
    type: 'GET',
    data: { status: status },
    success: function(data) {
        console.log(data);
        $('tbody').html(data); 
    },
    error: function(xhr) {
        console.log(xhr.responseText); 
    }
});
});
});
    </script>
    <style>
        td {
    max-width: 300px; /* Set your desired width */
    word-wrap: break-word;
    overflow-wrap: break-word;
    white-space: normal;
}
    </style>

        <!-- <script>
            $(function() {
                $('#itemTable').DataTable({
                    "paging": true,
                    "searching": true,
                    "ordering": true,
                    "responsive": true,
                });
            });
        </script> -->
    @endsection
</x-admin>
