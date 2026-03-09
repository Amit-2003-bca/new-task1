@extends('admin.layouts.app')

@section('content')
<style>
    /* Custom CSS for Loader (spinner) */
.spinner-border {
    animation: spin 1s linear infinite !important;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style> 
<div class="container-fluid ">
    <h2 class="mb-4 mt-2">📧 Constant Contact Dashboard</h2>

    {{-- Flash message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
       {{-- <a href="{{ route('constantcontact.syncUsers') }}"  id="sync-users-btn" class="btn btn-warning mb-3 end">
    <span id="button-text">Sync Users to Constant Contact</span>

    <!-- Loader Spinner -->
    <div id="loader" class="spinner-border text-light" style="display: none; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
        <span class="visually-hidden">Loading...</span>
    </div>
</a> --}}
                         @canany(['e-blast-send-email'])  
                         <a href="{{ route('constantcontact.syncUsers') }}" 
                                class="btn btn-sm btn-warning send-btn mb-3 end" onclick="syncbutton(this)">
                                <span class="btn-text">Sync Users to Constant Contact</span>
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                         </a>
                        @endcan    
   {{-- <a href="javascript:void(0)" id="sync-users-btn" class="btn btn-warning mb-3 end">
    <span id="button-text">Sync Users to Constant Contact</span>
    
    
</a> --}}

    {{-- ================= Contact Lists ================= --}}
    {{-- <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mt-10">📂 Contact Lists</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>List ID</th>
                        <th>Name</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lists as $index => $list)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><code>{{ $list['list_id'] ?? 'N/A' }}</code></td>
                            <td>{{ $list['name'] ?? 'N/A' }}</td>
                            <td>{{ isset($list['created_at']) ? \Carbon\Carbon::parse($list['created_at'])->format('d M, Y') : '---' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No Lists Found!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div> --}}

    {{-- ================= Campaigns ================= --}}
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h5 class="mt-10">📨 Email Campaigns</h5>
        </div>
        <div class="card-body">
            <table id="dataTable" class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>Emial Template Name</th>
                        {{-- <th>Subject</th> --}}
                        <th>Status</th>
                        <th>Created</th>
                        {{-- <th>Scheduled Date</th> --}}
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($campaigns as $index => $campaign)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $campaign['name'] ?? 'N/A' }}</td>
                            {{-- <td>{{ $campaign['subject'] ?? 'N/A' }}</td> --}}
                            <td>
                                <span class="badge 
                                    @if(($campaign['current_status'] ?? '') === 'DRAFT') bg-secondary
                                    @elseif(($campaign['current_status'] ?? '') === 'SCHEDULED') bg-warning
                                    @elseif(($campaign['current_status'] ?? '') === 'SENT') bg-success
                                    @else bg-light text-dark
                                    @endif">
                                    {{ $campaign['current_status'] ?? 'N/A' }}
                                </span>
                            </td>
                            <td>{{ isset($campaign['created_at']) ? \Carbon\Carbon::parse($campaign['created_at'])->format('d M, Y') : 'N/A' }}</td>
                            {{-- <td>{{ isset($campaign['scheduled_date']) ? \Carbon\Carbon::parse($campaign['scheduled_date'])->format('d M, Y h:i A') : '---' }}</td> --}}
                            <td>
                                {{-- <a href="{{ route('constantcontact.show', $campaign['campaign_id']) }}" 
                                   class="btn btn-sm btn-info">View</a> --}}

                                    {{-- <a href="{{ route('constantcontact.ready', $campaign['campaign_id']) }}" 
       class="btn btn-sm btn-info">Mark Ready</a> --}}

                                {{-- <form action="#" 
                                      method="POST" class="d-inline">
                                    @csrf 
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form> --}}
                                @if($campaign['current_status'] == 'Done')
                                <a href="javascript:void(0)" 
                                   class="btn btn-sm btn-info">Sent</a>
                                @else  
                                @canany(['e-blast-send-email'])    
                                <a href="{{ route('constantcontact.send', $campaign['campaign_id']) }}" 
                                class="btn btn-sm btn-success send-btn" onclick="showLoader(this)">
                                <span class="btn-text">Send</span>
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                </a>
                                @endcanany
                                @endif   
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No Campaigns Found!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#sync-users-btn').click(function(event) {
            event.preventDefault();  // Prevent default link behavior (which would reload the page)

            // Disable button and change text
            $('#sync-users-btn').attr('disabled', true); // Disable the button
            $('#button-text').text('Syncing...');         // Change button text

            // Show the loader spinner inside the button
            $('#loader').show(); 

            // Perform the redirection manually after some time to show loading state
            setTimeout(function() {
                // Now allow the page to navigate to the route
                window.location.href = "{{ route('constantcontact.syncUsers') }}";
            }, 100); // Delay to ensure user sees the loader before redirect
        });
    });
</script>

<script>
    function syncbutton(button) {
        // Text ko "Processing..." me badal do
        button.querySelector('.btn-text').innerText = "Processing...";
        
        // Loader show karo
        button.querySelector('.spinner-border').classList.remove('d-none');
        
        // Button disable kar do taaki dobara click na ho
        button.classList.add('disabled');
    }
</script>

<script>
    function showLoader(button) {
        // Text ko "Processing..." me badal do
        button.querySelector('.btn-text').innerText = "Processing...";
        
        // Loader show karo
        button.querySelector('.spinner-border').classList.remove('d-none');
        
        // Button disable kar do taaki dobara click na ho
        button.classList.add('disabled');
    }
</script>
@endsection
