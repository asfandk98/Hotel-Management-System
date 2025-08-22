@extends('admin.layouts.master')

@section('title', 'Add Hotel')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Add New Hotel</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.hotels.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group mb-3">
            <label for="name">Hotel Name <span class="text-danger">*</span></label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="location">Location <small class="text-muted">(optional)</small></label>
            <input type="text" name="location" id="location" class="form-control" value="{{ old('location') }}">
        </div>

        <div class="form-group mb-3">
            <label for="description">Description <small class="text-muted">(optional)</small></label>
            <textarea name="description" id="description" class="form-control" rows="4" placeholder="Write hotel description...">{{ old('description') }}</textarea>
        </div>

        <div class="form-group mb-3">
            <label for="amenities">Amenities <small class="text-muted">(comma separated)</small></label>
            <textarea name="amenities" id="amenities" class="form-control" rows="3" placeholder="e.g. Free WiFi, Parking, Swimming Pool">{{ old('amenities') }}</textarea>
        </div>

        <div class="form-group mb-3">
            <label for="images">Hotel Images <small class="text-muted">(You can select multiple)</small></label>
            <input type="file" name="images[]" id="images" class="form-control" multiple accept="image/*">
        </div>

        <button type="submit" class="btn btn-success">Add Hotel</button>
        <a href="{{ route('admin.hotels.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
