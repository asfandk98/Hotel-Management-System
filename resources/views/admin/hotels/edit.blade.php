@extends('admin.layouts.master')

@section('title', 'Edit Hotel')

@section('content')
<div class="container py-4">
    <h1>Edit Hotel</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.hotels.update', $hotel->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Hotel Name <span class="text-danger">*</span></label>
            <input type="text" name="name" id="name" class="form-control" 
                   value="{{ old('name', $hotel->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="location" class="form-label">Location (optional)</label>
            <input type="text" name="location" id="location" class="form-control" 
                   value="{{ old('location', $hotel->location) }}">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" rows="4" class="form-control" placeholder="Hotel description...">{{ old('description', $hotel->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="amenities" class="form-label">Amenities (comma separated)</label>
            <textarea name="amenities" id="amenities" class="form-control" rows="3"
                      placeholder="e.g. Free WiFi, Parking, Swimming Pool">{{ old('amenities', is_array($hotel->amenities) ? implode(', ', $hotel->amenities) : $hotel->amenities) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update Hotel</button>
        <a href="{{ route('admin.hotels.index') }}" class="btn btn-secondary ms-2">Back</a>
    </form>
</div>
@endsection
