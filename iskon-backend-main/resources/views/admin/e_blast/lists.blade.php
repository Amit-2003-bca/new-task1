@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>Constant Contact - Lists</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>List ID</th>
                <th>Name</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($lists as $list)
                <tr>
                    <td>{{ $list['list_id'] }}</td>
                    <td>{{ $list['name'] }}</td>
                    <td>{{ $list['created_at'] ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No lists found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
