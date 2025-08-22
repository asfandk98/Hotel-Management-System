@extends('admin.layouts.master')

@section('title', 'Edit Room')

@section('content')
<h2>Edit Room</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Room Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $room->title) }}" required>
    </div>

   <div class="mb-3">
    <label class="form-label">Room Type</label>
    <select name="room_type" class="form-control" required>
        <option value="">-- Select Room Type --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->slug }}" 
                {{ old('room_type', $room->room_type ?? '') == $category->slug ? 'selected' : '' }}>
                {{ ucfirst($category->name) }}
            </option>
        @endforeach
    </select>
</div>
    <div class="mb-3">
        <label class="form-label">Guests</label>
        <input type="number" name="guests" class="form-control" value="{{ old('guests', $room->guests) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Room Size</label>
        <input type="text" name="size" class="form-control" value="{{ old('size', $room->size) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Price ($)</label>
        <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price', $room->price) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description', $room->description) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Current Image</label><br>
        @if ($room->image)
            <img src="{{ asset('storage/' . $room->image) }}" alt="" width="100">
        @else
            <span class="text-muted">No Image</span>
        @endif
    </div>

    <div class="mb-3">
        <label class="form-label">Change Image</label>
        <input type="file" name="image" class="form-control">
    </div>

    <a href="{{ route('admin.rooms.calendar', $room->id) }}" class="btn btn-warning">Manage Blocked Dates</a>

    <button type="submit" class="btn btn-primary mt-2">Update Room</button>
</form>
@endsection
