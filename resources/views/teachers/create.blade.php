@extends('layouts.app')

@section('content')
<h4>Add New Teacher</h4>

<form action="{{ route('teachers.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Teacher Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
