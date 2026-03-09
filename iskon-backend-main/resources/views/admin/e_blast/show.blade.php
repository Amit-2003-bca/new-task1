 @extends('admin.layouts.app')

@section('content')
<div class="container">
    <h1>Campaign Detail</h1>
    <p><strong>Name:</strong> {{ $campaign['name'] ?? 'N/A' }}</p>
    <p><strong>Subject:</strong> {{ $campaign['subject'] ?? 'N/A' }}</p>
    <p><strong>Status:</strong> {{ $campaign['status'] ?? 'N/A' }}</p>
</div>
@endsection
