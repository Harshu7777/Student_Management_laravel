@extends('layouts.app')

@section('content')
<a href="{{ route('divisions.create') }}" class="btn btn-primary mb-3">Add Division</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($divisions as $division)
        <tr>
            <td>{{ $division->id }}</td>
            <td>{{ $division->name }}</td>
            <td>{{ $division->description }}</td>
            <td>
                <a href="{{ route('divisions.edit', $division->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('divisions.destroy', $division->id) }}" method="POST" style="display:inline-block;">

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
