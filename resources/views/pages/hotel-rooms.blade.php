@extends('layouts.master')

@section('content')

@php
    $checkinPrefill = request()->query('checkin', '');
    $checkoutPrefill = request()->query('checkout', '');
    $amenities = $hotel->amenities ?? [];
@endphp

<style>
section.py-5 {
    background: #fff;
    color: #333333;
}

.bg-light .form-label {
    font-weight: 600;
}

.gallery-slider {
    overflow: hidden;
    background-color: #f9f9f9;
}

.gallery-track {
    display: flex;
    width: calc(300px * 14); /* 7 images × 2 loops */
    animation: scrollGallery 40s linear infinite;
}

.gallery-slide {
    flex: 0 0 auto;
    width: 300px;
    margin: 0 10px;
    border-radius: 10px;
    overflow: hidden;
}

.gallery-slide img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.text-muted {
    color: #fff !important;
}

@keyframes scrollGallery {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}

#calendar {
    border-radius: 10px;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
    background: #fff;
    max-width: 100%;
    height: 350px;
}
</style>

<!-- Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<section class="bg-dark text-white py-5 position-relative"
         style="background-image: url('{{ asset('assets/images/herosection/breadcrumb.jpg') }}'); background-size: cover; background-position: center;">

    <div class="container position-relative" style="z-index: 3;">
        <h1 class="display-4">Hotel Details</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 m-0">
                <li class="breadcrumb-item"><a href="/" class="text-white">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ $hotel->name }}</li>
            </ol>
        </nav>
    </div>

    <img src="{{ asset('assets/images/herosection/bottom-shape2.png') }}" alt="Wave Shape"
         style="position: absolute; bottom: -1px; left: 0; width: 100%; z-index: 2;">
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">

            <!-- Left Content: Hotel Image + Details -->
            <div class="col-lg-8">
@if($hotel->images->count())
  <div id="hotelImagesCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
    <div class="carousel-inner">
      @foreach($hotel->images as $key => $img)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
          <img src="{{ asset('storage/'.$img->image_path) }}" class="d-block w-100" alt="Hotel Image {{ $key+1 }}">
        </div>
      @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#hotelImagesCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#hotelImagesCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
@else
  <img src="{{ asset('images/hotels/default-hotel.jpg') }}" alt="{{ $hotel->name }}" class="img-fluid rounded mb-4">
@endif


                <h2 class="fw-bold mb-3">{{ $hotel->name }}</h2>

                <p>{{ $hotel->description ?? 'No description available for this hotel.' }}</p>

                <h5 class="mt-5">Rooms Available</h5>
                <div class="row">
                    @foreach($hotel->rooms as $room)
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <img src="{{ $room->image ? asset('storage/'.$room->image) : 'https://via.placeholder.com/400x250' }}" class="card-img-top" alt="{{ $room->title }}">
                                <div class="card-body">
                                    <h6>{{ $room->title }}</h6>
                                    <p>Type: {{ $room->room_type ?? 'N/A' }}</p>
                                    <p>Size: {{ $room->size ?? 'N/A' }}</p>
                                    <p>Price: ${{ number_format($room->price, 2) }}</p>
                                    <a href="{{ route('rooms.details', $room->id) }}" class="btn btn-primary">Book / Discover More</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

               <ul class="list-unstyled mt-4">
                    <li class="mb-2"><i class="bi bi-check-circle text-warning me-2"></i><strong>Location:</strong> {{ $hotel->location ?? 'N/A' }}</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-warning me-2"></i><strong>Star Rating:</strong> {{ $hotel->star_rating ?? 'N/A' }}</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-warning me-2"></i><strong>Check-In:</strong> From 2:00 PM</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-warning me-2"></i><strong>Check-Out:</strong> Until 12:00 PM</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-warning me-2"></i><strong>Contact:</strong> {{ $hotel->phone ?? 'N/A' }}</li>
                </ul>

<div class="bg-light p-4 rounded shadow-sm mb-4" style="max-width: 400px;">
    <h5 class="mb-3">Amenities</h5>
    <ul class="list-unstyled m-0">
        @forelse($amenities as $amenity)
            <li class="mb-2 d-flex align-items-center">
                <i class="bi bi-check-circle text-warning me-2"></i>
                <span>{{ ucfirst($amenity) }}</span>
            </li>
        @empty
            <li class="mb-2 d-flex align-items-center"><i class="bi bi-check-circle text-warning me-2"></i>Free WiFi Available</li>
            <li class="mb-2 d-flex align-items-center"><i class="bi bi-check-circle text-warning me-2"></i>Free Car Parking</li>
            <li class="mb-2 d-flex align-items-center"><i class="bi bi-check-circle text-warning me-2"></i>Food & Drink</li>
            <li class="mb-2 d-flex align-items-center"><i class="bi bi-check-circle text-warning me-2"></i>24-hour Front Desk</li>
        @endforelse
    </ul>
</div>

            </div>
        </div>
    </div>
</section>



@endsection
