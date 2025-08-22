@extends('admin.layouts.master')
@section('title', 'Hero Slides')

@section('content')
<h2>Hero Slides</h2>
<a href="{{ route('admin.hero.create') }}" class="btn btn-primary mb-3">Add Slide</a>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Subtitle</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($slides as $slide)
        <tr>
            <td><img src="{{ asset('storage/' . $slide->image) }}" width="100"></td>
            <td>{{ $slide->title }}</td>
            <td>{{ $slide->subtitle }}</td>
            <td>
                <a href="{{ route('admin.hero.edit', $slide->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.hero.destroy', $slide->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
