@extends('layouts.app')

@section('content')
<h4>Edit Division</h4>

<form action="{{ route('divisions.update', $division->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Division Name</label>
        <input type="text" name="name" value="{{ $division->name }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control">{{ $division->description }}</textarea>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('divisions.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
