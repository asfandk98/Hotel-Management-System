@extends('admin.layouts.master')

@section('title', 'Add New Room')

@section('content')
<div class="container mt-4">
    <h2>Add New Room</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> Please fix the following errors:<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="hotel_id" class="form-label">Select Hotel</label>
            <select name="hotel_id" class="form-control" required>
                <option value="">-- Select Hotel --</option>
                @foreach ($hotels as $hotel)
                    <option value="{{ $hotel->id }}" {{ old('hotel_id') == $hotel->id ? 'selected' : '' }}>
                        {{ $hotel->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Room Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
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
            <input type="number" name="guests" class="form-control" value="{{ old('guests') }}" min="1" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Room Size</label>
            <input type="text" name="size" class="form-control" value="{{ old('size') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Price ($)</label>
            <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="">-- Select Status --</option>
                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Room Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label">Description (optional)</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Add Room</button>
    </form>
</div>
@endsection
