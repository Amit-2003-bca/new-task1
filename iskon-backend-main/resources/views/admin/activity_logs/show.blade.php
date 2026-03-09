@extends('admin.layouts.app')

@section('content')

<style>
    /* Activity Log Details page only */
    .activity-details-page .card-body,
    .activity-details-page table td,
    .activity-details-page table th {
        font-size: 12px;
    }

    .activity-details-page .summary-label {
        font-size: 11px;
        color: #6c757d;
    }

    .activity-details-page .summary-value {
        font-size: 13px;
        font-weight: 600;
    }

    .activity-details-page h5 {
        font-size: 13px;
        font-weight: 600;
    }

    .activity-details-page .badge {
        font-size: 11px;
        padding: 6px 10px;
    }
</style>

{{-- Toolbar --}}
<div class="custom-app-toolbar">
    <div class="left">
        <p>Activity Log Details</p>
        <ul>
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li><a href="{{ route('admin.activity.logs') }}">Activity Logs</a></li>
            <li><span>Details</span></li>
        </ul>
    </div>
</div>

<div class="app-content flex-column-fluid activity-details-page">
    <div class="app-container container-xxl">

        {{-- Summary --}}
        <div class="card mb-4">
            <div class="card-body">
                <div class="row gy-3">

                    <div class="col-md-4">
                        <div class="summary-label">Admin</div>
                        <div class="summary-value">
                            {{ optional($log->causer)->name ?? 'System' }}
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="summary-label">Action</div>
                        @if($log->description === 'updated')
                            <span class="badge bg-info text-white">Updated</span>
                        @elseif($log->description === 'deleted')
                            <span class="badge bg-danger text-white">Deleted</span>
                        @elseif($log->description === 'created')
                            <span class="badge bg-success text-white">Created</span>
                        @else
                            <span class="badge bg-secondary">{{ ucfirst($log->description) }}</span>
                        @endif
                    </div>

                    <div class="col-md-3">
                        <div class="summary-label">Module</div>
                        <div class="summary-value">
                            {{ class_basename($log->subject_type) }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="summary-label">Time</div>
                        <div class="summary-value">
                            {{ $log->created_at->format('M d Y') }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- DATA LOGIC --}}
        @php
            $isDelete = $log->description === 'deleted';

            $old = $log->properties['old'] ?? [];
            $new = $log->properties['attributes'] ?? [];

            // DELETE case → show deleted record snapshot
            if ($isDelete && empty($old)) {
                $old = $new;
                $new = [];
            }
        @endphp

        {{-- Changed Fields --}}
       @if(count($old) || count($new))
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Changed Fields</h5>
        </div>

        <div class="card-body p-0">
            <table class="table table-bordered table-striped mb-0 align-middle">
                <thead style="background-color:#00315C; color:white;">
                    <tr>
                        <th width="30%">Field</th>
                        <th width="35%">Old Value</th>
                        <th width="35%">New Value</th>
                    </tr>
                </thead>
                <tbody>

                {{-- DELETE --}}
                @if($isDelete)
                    @foreach($old as $field => $value)
                        <tr>
                            <td class="fw-semibold">{{ $field }}</td>

                            <td>
                                @php
                                    $val = is_array($value) ? json_encode($value) : $value;
                                @endphp

                                @if(in_array($field, ['created_at','updated_at','last_login_at','last_updated_at']) && $val !== '-')
                                    {{ \Carbon\Carbon::parse($val)->format('m-d-Y') }}
                                @else
                                    {{ $val }}
                                @endif
                            </td>

                            <td class="text-muted">—</td>
                        </tr>
                    @endforeach

                {{-- CREATE / UPDATE --}}
                @else
                    @foreach($new as $field => $value)
                        @php
                            $oldValue = $old[$field] ?? '-';

                            // Safe date formatter (handles ISO + normal)
                            $formatDate = function ($date) {
                                try {
                                    return \Carbon\Carbon::parse($date)->format('m-d-Y');
                                } catch (\Exception $e) {
                                    return $date;
                                }
                            };
                        @endphp

                        <tr>
                            <td class="fw-semibold">{{ $field }}</td>

                            {{-- OLD VALUE --}}
                            <td class="text-muted">
                                @if(in_array($field, ['created_at','updated_at','last_login_at','last_updated_at']) && $oldValue !== '-')
                                    {{ $formatDate($oldValue) }}
                                @else
                                    {{ is_array($oldValue) ? json_encode($oldValue) : $oldValue }}
                                @endif
                            </td>

                            {{-- NEW VALUE --}}
                            <td>
                                @if(in_array($field, ['created_at','updated_at','last_login_at','last_updated_at']))
                                    {{ $formatDate($value) }}
                                @else
                                    {{ is_array($value) ? json_encode($value) : $value }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endif

                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="alert alert-warning mt-4">
        No field-level changes found for this action.
    </div>
@endif


        {{-- Back --}}
        <div class="mt-4">
            <a href="{{ route('admin.activity.logs') }}" class="btn btn-secondary">
                ← Back to Activity Logs
            </a>
        </div>

    </div>
</div>

@endsection
