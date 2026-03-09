@extends('admin.layouts.app')

@section('content')

{{-- Toolbar --}}
<div class="custom-app-toolbar">
    <div class="left">
        <p>Admin Activity Logs</p>
        <ul>
            <li>
                <a href="{{ route('admin.dashboard') }}">Home</a>
            </li>
            <li>
                <a href="javascript:void(0)">Admin</a>
            </li>
            <li>
                <span>Activity Logs</span>
            </li>
        </ul>
    </div>
</div>

{{-- Content --}}
<div class="app-content flex-column-fluid">
    <div class="app-container container-xxl">

        <div class="card">
            <div class="card-body pt-0">

                <div class="table-responsive mt-4">
                  <form method="GET" class="row g-3 mb-4">

    {{-- Admin --}}
    <div class="col-md-4">
        <label class="form-label fw-semibold">Admin</label>
        <select name="admin_id" class="form-select">
            <option value="">-- All Admins --</option>
            @foreach($admins as $admin)
                <option value="{{ $admin->id }}"
                    {{ request('admin_id') == $admin->id ? 'selected' : '' }}>
                    {{ $admin->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Action --}}
    <div class="col-md-4">
        <label class="form-label fw-semibold">Action</label>
        <select name="action" class="form-select">
            <option value="">-- All Actions --</option>
            <option value="created" {{ request('action')=='created' ? 'selected' : '' }}>Created</option>
            <option value="updated" {{ request('action')=='updated' ? 'selected' : '' }}>Updated</option>
            <option value="deleted" {{ request('action')=='deleted' ? 'selected' : '' }}>Deleted</option>
        </select>
    </div>

    {{-- Buttons --}}
    <div class="col-md-4 d-flex align-items-end justify-content-end gap-2">
        <button type="submit" class="btn btn-primary">
            Filter
        </button>
        <a href="{{ route('admin.activity.logs') }}" class="btn btn-secondary">
            Reset
        </a>
    </div>

</form>


                    <table class="table table-hover table-bordered align-middle">
    <thead style="background-color:#00315C; color:white;">
        <tr>
            <th>Admin</th>
            <th>Activity</th>
            <th>Module</th>
            <th>Record ID</th>
            <th>Time</th>
            <th class="text-center">View</th>
        </tr>
    </thead>
    <tbody>
        @forelse($logs as $log)

            @php
                // Badge color by action
                $badge = match($log->description) {
                    'created' => 'success',
                    'updated' => 'info',
                    'deleted' => 'danger',
                    default => 'secondary'
                };

                // Title saved in activity properties
                $title = $log->properties['record_title'] ?? null;
            @endphp

            <tr>
                {{-- Admin --}}
                <td>
                    {{ optional($log->causer)->name ?? 'System' }}
                </td>

                {{-- Activity Message --}}
                <td>
                    <span class="badge bg-{{ $badge }}">
                        {{ ucfirst($log->description) }}
                    </span>

                    @if($title)
                        <div class="small text-muted mt-1">
                            {{ $title }}
                        </div>
                    @endif
                </td>

                {{-- Module --}}
                <td>
                    {{ class_basename($log->subject_type) ?? '-' }}
                </td>

                {{-- Record ID --}}
                <td>
                    {{ $log->subject_id ?? '-' }}
                </td>

                {{-- Time --}}
                <td>
                    {{ $log->created_at->format('d M Y') }}
                </td>

                {{-- View --}}
                <td class="text-center">
                    <a href="{{ route('admin.activity.logs.show', $log->id) }}"
                       class="btn btn-sm btn-primary">
                        View
                    </a>
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="6" class="text-center text-muted">
                    No activity logs found
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

                </div>

                {{-- Pagination --}}
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of {{ $logs->total() }} entries
                    </div>
                    <div>
                        {{ $logs->links() }}
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
