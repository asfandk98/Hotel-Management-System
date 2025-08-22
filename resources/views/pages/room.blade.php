@extends('layouts.master')

@section('content')

<section class="bg-dark text-white py-5 position-relative"
         style="background-image: url('{{ asset('assets/images/herosection/breadcrumb.jpg') }}'); background-size: cover; background-position: center;">
    <div class="container position-relative" style="z-index: 3;">
        <h1 class="display-4 text-muted">Rooms & Suites</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 m-0">
                <li class="breadcrumb-item"><a href="/" class="text-white">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Rooms & Suites</li>
            </ol>
        </nav>
    </div>

    <!-- Wave Shape -->
    <img src="{{ asset('assets/images/herosection/bottom-shape2.png') }}" alt="Wave Shape"
         style="position: absolute; bottom: -1px; left: 0; width: 100%; z-index: 2;">
</section>

<section class="py-5 bg-light">
    <div class="container text-center mb-5">
        <p class="text-uppercase text-dark small">Explore</p>
        <h2 class="fw-bold text-dark">Rooms & Suites</h2>
    </div>

    <div class="container">
        <div class="row g-4">
            @forelse ($rooms as $room)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="position-relative">
                            <img src="{{ $room->image ? asset('storage/' . $room->image) : 'https://via.placeholder.com/600x400' }}" class="card-img-top" alt="{{ $room->title }}">
                            <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2 p-2">AED {{ $room->price }} / NIGHT</span>
                        </div>
                        <div class="card-body text-start">
                            <small class="text-muted d-block mb-1">{{ $room->room_type }}</small>
                            <h5 class="card-title">{{ $room->title }}</h5>
                            <div class="d-flex justify-content-between text-muted small mb-3">
                                <span><i class="bi bi-fullscreen"></i> {{ $room->size }}</span>
                                <span><i class="bi bi-people"></i> {{ $room->guests }} Guests</span>
                            </div>
                            <a href="{{ route('rooms.details', $room->id) }}" class="text-decoration-none text-primary fw-semibold">DISCOVER MORE</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">No rooms available at the moment.</p>
            @endforelse
        </div>
    </div>
</section>

@endsection
@push('scripts')    