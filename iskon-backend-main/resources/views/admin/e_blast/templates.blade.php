@extends('admin.layouts.app')
@section('content')
<div class="container">
    <h2>Available Email Templates</h2>

    @if($templates)
        <div class="row">
            @foreach($templates as $template)
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-header">{{ $template['name'] }}</div>
                        <div class="card-body">
                            <iframe srcdoc="{{ $template['html_content'] ?? '' }}" style="width:100%;height:200px;border:none;"></iframe>
                        </div>
                        <div class="card-footer text-center">
                            <form method="POST" action="{{ route('campaign.create') }}">
                                @csrf
                                <input type="hidden" name="template_id" value="{{ $template['template_id'] }}">
                                <button class="btn btn-primary btn-sm">Use This Template</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>No templates found.</p>
    @endif
</div>
@endsection
