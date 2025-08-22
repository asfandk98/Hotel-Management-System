@extends('layouts.master')

@section('title', 'About Us')

@section('content')

<style>
    .text-muted-dark{
        color: #333 !important;
    }
</style>
<!-- Hero Section -->
<section class="bg-dark text-white py-5 position-relative"
         style="background-image: url('{{ asset('assets/images/herosection/about-hero.jpg') }}'); background-size: cover; background-position: center;">
    <div class="container position-relative" style="z-index: 3;">
        <h1 class="display-4">About Us</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 m-0">
                <li class="breadcrumb-item"><a href="/" class="text-white">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">About Us</li>
            </ol>
        </nav>
    </div>

    <!-- Wave Shape -->
    <img src="{{ asset('assets/images/herosection/bottom-shape2.png') }}" alt="Wave Shape"
         style="position: absolute; bottom: -1px; left: 0; width: 100%; z-index: 2;">
</section>

<!-- About Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="{{ asset('assets/images/gallery/About-us-dubai-hotel.webp') }}" class="img-fluid rounded-4 shadow" alt="About Us">
            </div>
            <div class="col-md-6">
                <h2 class="text-muted-dark fw-bold mb-3">Who We Are</h2>
                <p class="text-muted-dark mb-3">We are a team dedicated to providing the best luxury experiences for our guests. Our mission is to create unforgettable memories through comfort, style, and exceptional service.</p>
                <p class="text-muted-dark mb-4">From luxurious suites to exclusive deals, we ensure every detail is meticulously crafted for an extraordinary stay. Discover our passion for excellence and join us on a journey of unparalleled hospitality.</p>
                <a href="{{ url('/contact') }}" class="btn btn-warning fw-bold px-4 py-2 rounded-pill shadow">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<!-- Our Values Section -->
<section class="py-5">
    <div class="container text-center mb-5">
        <p class="text-uppercase text-muted-dark small">Why Choose Us</p>
        <h2 class="fw-bold text-muted-dark">Our Core Values</h2>
    </div>
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 bg-white shadow-sm rounded-4 h-100">
                    <i class="bi bi-star-fill text-warning fs-1 mb-3"></i>
                    <h5 class="fw-bold mb-2">Excellence</h5>
                    <p class="text-muted-dark mb-0">Delivering outstanding experiences with attention to detail and quality.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white shadow-sm rounded-4 h-100">
                    <i class="bi bi-people-fill text-warning fs-1 mb-3"></i>
                    <h5 class="fw-bold mb-2">Customer Focus</h5>
                    <p class="text-muted-dark mb-0">Your comfort and satisfaction are our top priorities.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white shadow-sm rounded-4 h-100">
                    <i class="bi bi-lightning-fill text-warning fs-1 mb-3"></i>
                    <h5 class="fw-bold mb-2">Innovation</h5>
                    <p class="text-muted-dark mb-0">Constantly improving our services and offering unique experiences.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-5 bg-light">
    <div class="container text-center mb-5">
        <p class="text-uppercase text-muted-dark  small">Meet Our Team</p>
        <h2 class="fw-bold text-muted-dark ">Our Dedicated Professionals</h2>
    </div>
    <div class="container">
        <div class="row g-4">
            @foreach (range(1, 3) as $member)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <img src="{{ asset('assets/images/team/team' . $member . '.jpg') }}" class="card-img-top rounded-top-4" alt="Team Member {{ $member }}">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">Member Name {{ $member }}</h5>
                            <p class="text-muted small mb-2">Position {{ $member }}</p>
                            <p class="text-muted">Our team member brings professionalism and passion to make your experience memorable.</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
