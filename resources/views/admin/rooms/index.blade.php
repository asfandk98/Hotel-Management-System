@extends('admin.layouts.master')

@section('title', 'All Rooms')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>All Rooms by Hotel</h2>
    <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">Add New Room</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@foreach ($hotels as $hotel)
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            {{ $hotel->name }} ({{ $hotel->location }})
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Room Type</th>
                        <th>Guests</th>
                        <th>Size</th>
                        <th>Price</th>
                        <th>Image</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hotel->rooms as $room)
                        <tr>
                            <td>{{ $room->title }}</td>
                            <td>{{ $room->room_type }}</td>
                            <td>{{ $room->guests }}</td>
                            <td>{{ $room->size }}</td>
                            <td>${{ number_format($room->price, 2) }}</td>
                            <td>
                                @if ($room->image)
                                    <img src="{{ asset('storage/' . $room->image) }}" alt="" width="70">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.rooms.toggleStatus', $room->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-{{ $room->status == 'active' ? 'danger' : 'success' }}">
                                        {{ $room->status == 'active' ? 'Block' : 'Unblock' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <a href="{{ route('admin.rooms.edit', $room->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endforeach
@endsection