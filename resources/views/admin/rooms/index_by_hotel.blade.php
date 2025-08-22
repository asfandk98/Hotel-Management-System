@extends('admin.layouts.master')

@section('title', 'Rooms for ' . $hotel->name)

@section('content')
<div class="container">
    <h1>Rooms for <strong>{{ $hotel->name }}</strong></h1>

    <a href="{{ route('admin.rooms.create') }}" class="btn btn-success mb-3">Add New Room</a>

    @if($rooms->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Room Name</th>
                    <th>Status</th>
                    <th>Blocked Dates</th>
                    <th>Actions</th>
                </tr>
            </thead>
           <tbody>
    @foreach ($rooms as $room)
        <tr>
            <td>{{ $room->id }}</td>
            <td>{{ $room->title }}</td>
            <td>
                @if($room->status === 'active')
                   <span class="badge bg-success">Active</span>
                @else
                    <span class="badge badge-danger">Inactive</span>
                @endif
            </td>
            <td>
                <a href="{{ route('admin.rooms.calendar', $room->id) }}" class="btn btn-info btn-sm">View Calendar</a>
            </td>
            <td>
                <a href="{{ route('admin.rooms.edit', $room->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('Are you sure you want to delete this room?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
</tbody>
        </table>
    @else
        <p>No rooms found for this hotel.</p>
    @endif
</div>
@endsection
