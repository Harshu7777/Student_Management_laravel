@extends('layouts.app')

@section('content')
<h4>Edit Subject</h4>

<form action="{{ route('subjects.update', $subject->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Subject Name</label>
        <input type="text" name="name" value="{{ $subject->name }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control">{{ $subject->description }}</textarea>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
