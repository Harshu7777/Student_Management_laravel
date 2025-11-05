@extends('layouts.app')

@section('content')
<a href="{{ route('classes.create') }}" class="btn btn-primary mb-3">Add Class</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Class Name</th>
            <th>Division</th>
            <th>Teacher</th>
            <th>Subject Based?</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($classes as $class)
        <tr>
            <td>{{ $class->id }}</td>
            <td>{{ $class->name }}</td>
            <td>{{ $class->division?->name ?? '-' }}</td>
            <td>{{ $class->teacher?->name ?? '-' }}</td>
            <td>{{ $class->is_subject_based ? 'Yes' : 'No' }}</td>
            <td>{{ $class->description }}</td>
            <td>
                <a href="{{ route('classes.edit', $class->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('classes.destroy', $class->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>

</table>
<a href="{{ route('welcome') }}" class="btn btn-secondary">⬅ Back to Dashboard</a>
@endsection
