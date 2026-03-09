@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h3>Add New Permission</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.permissions.store') }}" method="POST">
        @csrf
        <div class="mb-3">
        <label class="form-label">Parent Module</label>
        <input type="text" name="parent_name" class="form-control" >
    </div>

    <div class="mb-3">
        <label class="form-label">Permission Name</label>
        <input type="text" name="name" class="form-control"  required>
    </div>


        <button type="submit" class="btn btn-primary">Create Permission</button>
    </form>
</div>
@endsection
