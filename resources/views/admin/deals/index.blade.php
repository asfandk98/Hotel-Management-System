@extends('admin.layouts.master')
@section('title', 'All Deals')
@section('content')
<h1>All Deals</h1>

<a href="{{ route('admin.deals.create') }}" class="btn btn-primary mb-3">Add New Deal</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Price</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($deals as $deal)
        <tr>
            <td><img src="{{ asset('storage/' . $deal->image) }}" width="80"></td>
            <td>{{ $deal->title }}</td>
            <td><del>${{ $deal->original_price }}</del> <strong>${{ $deal->discounted_price }}</strong></td>
            <td>{{ $deal->category }}</td>
            <td>
                <a href="{{ route('admin.deals.edit', $deal->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.deals.destroy', $deal->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this deal?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $deals->links() }}
@endsection
