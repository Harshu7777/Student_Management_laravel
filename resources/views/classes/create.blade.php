@extends('layouts.app')

@section('content')
<h4>Add New Class</h4>

<form action="{{ route('classes.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Class Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Select Division</label>
        <select name="division_id" class="form-select" required>
            <option value="">-- Choose Division --</option>
            @foreach($divisions as $division)
                <option value="{{ $division->id }}">{{ $division->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Assign Teacher</label>
        <select name="teacher_id" class="form-select">
            <option value="">-- Choose Teacher --</option>
            @foreach($teachers as $teacher)
                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="is_subject_based" value="1">
        <label class="form-check-label">Is Subject Based</label>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('classes.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
