@extends('admin.layouts.master')

@section('title', 'Hotels List')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Hotels</h1>
        <a href="{{ route('admin.hotels.create') }}" class="btn btn-primary">Add New Hotel</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Description</th>
                    <th>Amenities</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($hotels as $hotel)
                    <tr>
                        <td>{{ $hotel->id }}</td>
                        <td>{{ $hotel->name }}</td>
                        <td>{{ $hotel->location ?? '-' }}</td>
                        <td style="max-width: 250px;">{{ Str::limit($hotel->description, 100, '...') ?? '-' }}</td>
                        <td>
                            @if(!empty($hotel->amenities) && is_array($hotel->amenities))
                                <ul class="mb-0 ps-3">
                                    @foreach($hotel->amenities as $amenity)
                                        <li>{{ $amenity }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <em>No amenities</em>
                            @endif
                        </td>
                        <td class="text-center" style="white-space: nowrap;">
                            <a href="{{ route('admin.hotels.edit', $hotel->id) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                            <a href="{{ route('admin.hotels.rooms', $hotel->id) }}" class="btn btn-sm btn-info me-1">View Rooms</a>
                            <form action="{{ route('admin.hotels.destroy', $hotel->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this hotel?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No hotels found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
