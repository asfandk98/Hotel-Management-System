@extends('layouts.master')
@section('title', 'Home')
@section('content')

    @include('sections.hero')
    
    <style>

     *{
margin: 0;
padding: 0;

     } 
     .text-muted {
    color: #fff !important;
}
  .facility-card {
    transition: all 0.3s ease;
    border: 2px solid transparent;
  }

  .facility-card:hover {
    border-color: #c8a96a;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    transform: translateY(-4px);
  }
.img-hover {
    transition: all 0.4s ease;
}

.img-hover:hover {
    transform: scale(1.05);
    filter: brightness(90%);
}

.btn-warning {
    transition: all 0.3s ease;
}

.btn-warning:hover {
    background-color: #e6b800; /* Slightly darker yellow */
    color: #fff;
}

.card {
    transition: all 0.4s ease;
}

.card:hover {
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    transform: translateY(-5px);
}
.rooms-carousel {
    padding-bottom: 20px;
}

.rooms-carousel .swiper-wrapper {
    display: flex;
}

.rooms-carousel .swiper-slide {
    display: flex;
    justify-content: center;
}

.swiper {
    overflow: hidden; /* Fix right shadow */
}
.rooms{
  background: #F8F8F8;
}
.heading small {
    color: #c2a074; /* Soft golden brown */
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 2px;
}
.heading h2 {
    font-family: 'Georgia', serif;
    font-weight: 400;
    margin-top: 0.5rem;
}
.letter-spacing-2 {
        letter-spacing: 2px;
    }
.button::after{
  color: #0d0d0d;
}

.scroll-container {
      overflow: hidden;
      background-color: #151414;
      color: white;
      border-top: 2px solid #e0c393;
      border-bottom: 2px solid #e0c393;
      white-space: nowrap;
    }

    .scroll-content {
      display: inline-block;
      animation: scroll-left 25s linear infinite;
    }

    .scroll-content span {
      margin: 0 30px;
      font-size: 18px;
      color: #fff;
      position: relative;
    }

    .scroll-content span::after {
      content: "✦";
      color: #d1a868;
      margin-left: 30px;
      position: absolute;
      right: -30px;
    }

    .scroll-content span:last-child::after {
      content: '';
    }

    @keyframes scroll-left {
      0% { transform: translateX(100%); }
      100% { transform: translateX(-100%); }
    }


    .section-title {
      text-align: center;
      margin-bottom: 50px;
    }
    .card-img-top {
      height: 280px;
      object-fit: cover;
      border-radius: 10px 10px 0 0;
    }
    .card {
      border: none;
      border-radius: 10px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.07);
      transition: all 0.3s ease-in-out;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .meta {
      font-size: 14px;
      color: #8f8f8f;
    }
    .meta span {
      margin: 0 10px;
    }
    .btn-view {
      border: 1px solid #b89a6e;
      color: #000;
      background-color: transparent;
      transition: 0.3s;
    }
    .btn-view:hover {
      background-color: #b89a6e;
      color: #fff;
    }

    /* gallery */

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

    @keyframes scrollGallery {
      0% {
        transform: translateX(0);
      }
      100% {
        transform: translateX(-50%);
      }
    }

    small.text-uppercase {
    color: black;
}
h2.fw-bold {
    color: black;
}
span.heading {
    color: black;
}
p.mb-4 {
    color: black;
}

    /* Responsive fallback */
    @media (max-width: 768px) {
      .gallery-slide {
        width: 200px;
      }
    }

</style>

    <!-- <section class="hero-section position-relative text-white py-5" style="background-color: #0d0d0d; overflow: hidden;">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <p class="text-uppercase mb-2" style="color: #c8a96a; letter-spacing: 2px; font-size: 0.85rem;">
          <i class="bi bi-arrow-right"></i> WELCOME TO OUR HOTEL
        </p>
        <h1 class="display-4 fw-bold mb-4" style="color: #fff; line-height: 1.3;">
          Experience A Luxurious Hotel Stay Comfort And Style
        </h1>
        <p class="text-muted mb-4 text-white" style="max-width: 90%; color: #fff !important;">
          Indulge in a luxurious hotel stay where comfort meets style,
          offering world-class amenities, elegant design, and exceptional personalized service.
        </p>
        <div class="d-flex gap-3">
          <a href="#" class="btn px-4 py-2" style="background-color: #c8a96a; color: #111; border: none;">DISCOVER ROOM</a>
          <a href="#" class="btn btn-outline-light px-4 py-2" style="border-color: #c8a96a; color: #c8a96a;">BOOK NOW</a>
        </div>
      </div>

      <div class="col-md-6 text-end position-relative">
        <div style="clip-path: polygon(100% 0%, 100% 85%, 10% 100%, 0 85%, 0 0);">
          <img src="{{ asset('assets/images/hero-1-img.png') }}" class="img-fluid" alt="Luxury Room" style="border-radius: 0;">
        </div>
      </div>
    </div>
  </div>
</section> -->


@php
    $hero = \App\Models\HeroSection::first();
@endphp

@if($hero)
<section class="hero-section position-relative text-white py-5" style="background-color: #0d0d0d; overflow: hidden;">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <p class="text-uppercase mb-2" style="color: #c8a96a; letter-spacing: 2px; font-size: 0.85rem;">
          <i class="bi bi-arrow-right"></i> {{ $hero->subtitle }}
        </p>
        <h1 class="display-4 fw-bold mb-4" style="color: #fff; line-height: 1.3;">
          {{ $hero->title }}
        </h1>
        <p class="text-muted mb-4 text-white" style="max-width: 90%;">
          {{ $hero->description }}
        </p>
        <div class="d-flex gap-3">
          @if($hero->button_1_text && $hero->button_1_link)
            <a href="{{ $hero->button_1_link }}" class="btn px-4 py-2" style="background-color: #c8a96a; color: #111; border: none;">
              {{ $hero->button_1_text }}
            </a>
          @endif
          @if($hero->button_2_text && $hero->button_2_link)
            <a href="{{ $hero->button_2_link }}" class="btn btn-outline-light px-4 py-2" style="border-color: #c8a96a; color: #c8a96a;">
              {{ $hero->button_2_text }}
            </a>
          @endif
        </div>
      </div>

      <div class="col-md-6 text-end position-relative">
        <div style="clip-path: polygon(100% 0%, 100% 85%, 10% 100%, 0 85%, 0 0);">
          <img src="{{ asset('storage/' . $hero->image) }}" class="img-fluid" alt="Luxury Room" style="border-radius: 0;">
        </div>
      </div>
    </div>
  </div>
</section>
@endif






<!-- resources/views/sections/facilities.blade.php -->
<section class="py-5 bg-white text-dark">
  <div class="container text-center">
    <p class="text-uppercase" style="color: #c8a96a; letter-spacing: 1px; font-size: 0.85rem;">
      <i class="bi bi-arrow-right"></i> Facilities
    </p>
    <h2 class="mb-5" style="font-weight: 600;">Hotel's Facilities</h2>

    <div class="row justify-content-center g-4">
      @foreach ([
        ['icon' => 'bi-key', 'text' => 'Smart Key'],
        ['icon' => 'bi-car-front-fill', 'text' => 'Free Car Parking'],
        ['icon' => 'bi-wifi', 'text' => 'Fast Wifi Internet'],
        ['icon' => 'bi-bell-fill', 'text' => 'Room Service'],
        ['icon' => 'bi-cup-straw', 'text' => 'Food & Drink'],
        ['icon' => 'bi-water', 'text' => 'Swimming - Pool'],
      ] as $facility)
        <div class="col-md-2 col-sm-4 col-6">
          <div class="facility-card border rounded-3 p-4 bg-light h-100 d-flex flex-column align-items-center justify-content-center">
            <i class="{{ $facility['icon'] }} mb-3" style="font-size: 2rem; color: #c8a96a;"></i>
            <p class="mb-0 fw-semibold">{{ $facility['text'] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>


<section class="  py-5 about-us bg-white !important">
  <div class="container">
    <div class="row align-items-center">
      <!-- Images Section -->
      <div class="col-lg-6 mb-4 mb-lg-0 position-relative">
        <div class="position-relative">
          <img src="{{ asset('assets/images/hotelimage.jpg') }}" alt="Hotel Interior" class="img-fluid rounded shadow">

          <!-- Pool Image -->
          <div class="position-absolute bottom-0 end-0 me-3 mb-3">
            <img src="{{ asset('assets/images/hotel-pool-image.jpg') }}" alt="Luxury Pool" class="img-fluid rounded shadow" style="width: 200px;">
          </div>

          <!-- Award Icon with Text Positioned Above Pool Image -->
          <div class="position-absolute" style="bottom: 230px; right: 71px; text-align: center;background:black;">
            <img src="{{ asset('assets/images/award.svg') }}" alt="Award Winning Hotel" class="img-fluid shadow p-2 bg-black " style="width: 112px;">
            <h6 class="mt-2 text-white p-2">Award Winning Hotel</h6>
          </div>
        </div>
      </div>

      <!-- Text Content Section -->
      <div class="col-lg-6">
        <h6 class="text-uppercase text-muted mb-2">About Us</h6>
        <h2 class="fw-bold mb-3 text-dark">More Than A Stay — A Legacy Of Luxury</h2>
        <p class=" mb-4">
          At our hotel, luxury is more than just a word – it’s a tradition. From exquisite design to personalized service,
          every detail is thoughtfully curated to create unforgettable experiences. Whether you're here for relaxation or
          celebration, we offer more than a stay – we offer a legacy of comfort, elegance, and world-class hospitality.
        </p>

        <!-- Icon List -->
        <ul class="list-unstyled mb-4 text-dark">
          <li class="mb-2"><i class="bi bi-lightbulb-fill text-warning me-2"></i>The Greatest Lighting</li>
          <li class="mb-2"><i class="bi bi-cup-hot-fill text-warning me-2"></i>Morning Meals for Everyone</li>
          <li class="mb-2"><i class="bi bi-car-front-fill text-warning me-2"></i>The Best Parking Space</li>
          <li><i class="bi bi-geo-alt-fill text-warning me-2"></i>Pick up & Drop</li>
        </ul>

        <!-- Buttons -->
        <div class="d-flex align-items-center gap-3">
          <a href="{{ route('about') }}" class="btn btn-warning text-white">About Us</a>
          <div class="d-flex align-items-center">
            <i class="bi bi-telephone-fill text-warning me-2"></i>
            <span class="fw-bold text-dark">+971 50 247 7593</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 rooms">
  <div class="container rooms">
    <div class="text-center mb-5 heading">
      <small class="text-uppercase " style="letter-spacing: 2px;">
        <i class="bi bi-arrow-right-short me-1" style="color: #c2a074;"></i> Hotels
      </small>
      <h2 class="fw-light display-6" style="font-family: 'Georgia', serif; color:black;">
        Reste’s Rooms & Suites
      </h2>
    </div>

    <div class="swiper rooms-carousel">
      <div class="swiper-wrapper">
        @foreach ($rooms as $room)
          <div class="swiper-slide px-2">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
              <div class="position-relative">
                @if($room->image)
                  <img src="{{ asset('storage/' . $room->image) }}"
                       class="card-img-top"
                       alt="{{ $room->name }}"
                       style="height: 250px; object-fit: cover;">
                @else
                  <img src="{{ asset('assets/images/default-room.jpg') }}"
                       class="card-img-top"
                       alt="No Image"
                       style="height: 250px; object-fit: cover;">
                @endif

                <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2 px-3 py-2 rounded-pill shadow">
                  ${{ number_format($room->price, 2) }} / NIGHT
                </span>
              </div>
              <div class="card-body">
                <h6 class="text-muted small mb-1">{{ $room->hotel->name ?? 'Hotel' }}</h6>
                <h5 class="card-title fw-bold">{{ $room->name }}</h5>
                <p class="text-muted small mb-3">
                  <i class="bi bi-arrows-fullscreen me-1"></i> {{ $room->size ?? 'N/A' }}
                  <span class="mx-2">|</span>
                  <i class="bi bi-people me-1"></i> {{ $room->capacity ?? 'N/A' }} Guests
                </p>
                <a href="{{ route('rooms.details', $room->id) }}" 
                   class="btn btn-warning btn-sm fw-bold rounded-pill px-4 py-2 shadow-sm">
                  Discover More
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>


<section class="py-5 rooms" id="partners">
  <div class="container rooms">
  
    <div class="swiper rooms-carousel">
      <div class="swiper-wrapper">
       <div class="container py-5">
  <div class="text-center mb-5 heading">
    <small class="text-uppercase " style="letter-spacing: 2px;">
      <i class="bi bi-arrow-right-short me-1" style="color: #c2a074;"></i> Hotels
    </small>
    <h2 class="fw-light display-6" style="font-family: 'Georgia', serif; color:black;">
      Our Partner Hotels
    </h2>
  </div>
  <div class="row">
    @foreach($hotels as $hotel)
      <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
          <img src="{{ $hotel->images->first() ? asset('storage/' . $hotel->images->first()->image_path) : 'https://via.placeholder.com/600x400' }}"
           class="card-img-top"
           alt="{{ $hotel->name }}"
           style="height: 250px; object-fit: cover;">
          <div class="card-body">
            <h5 class="fw-bold">{{ $hotel->name }}</h5>
            <p class="">{{ $hotel->location }}</p>
                   @if(!empty($hotel->amenities))
          <ul class="list-inline mb-2">
            @foreach($hotel->amenities as $amenity)
              <li class="list-inline-item badge bg-secondary text-white px-2 py-1">{{ $amenity }}</li>
            @endforeach
          </ul>
        @endif
            <a href="{{ route('hotel.rooms', $hotel->id) }}"
               class="btn btn-warning btn-sm fw-bold rounded-pill px-4 py-2 shadow-sm">
              View Rooms
            </a>
          </div>
        </div>
      </div>
    @endforeach
 
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>





<!-- hotels -->


<section class="position-relative" style="width:100%; height:600px; overflow:hidden;">
    <!-- YouTube Video Embed -->
    <div style="position:absolute; top:0; left:0; width:100%; height:100%; z-index:1; overflow:hidden;">
        <iframe src="https://www.youtube.com/embed/ANLNYC-pVcQ?autoplay=1&mute=1&loop=1&playlist=ANLNYC-pVcQ&controls=0&modestbranding=1&rel=0&showinfo=0"
                frameborder="0"
                allow="autoplay; fullscreen"
                allowfullscreen
                style="width:100vw; height:100vh; position:absolute; top:0; left:0; pointer-events:none;">
        </iframe>
    </div>

    <!-- Optional Dark Overlay for readability -->
    <div style="position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); z-index:2;"></div>

    <!-- Content Overlay -->
    <div class="container h-100 position-relative" style="z-index:3;">
        <div class="row justify-content-center align-items-center h-100">
            <div class="col-lg-10 text-center text-white">
                <h2 class="fw-light display-6" style="font-family: 'Georgia', serif;">
                    Explore Dubai City at Night
                </h2>
            </div>
        </div>
    </div>
</section>

<section class="py-5 position-relative bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <small class="text-uppercase text-muted letter-spacing-2 d-flex align-items-center justify-content-center gap-2">
                <span class="border-top border-secondary w-25"></span>
                <span class="heading">Exclusive Deals</span>
                <span class="border-top border-secondary w-25"></span>
            </small>
            <h2 class="display-5 fw-light mt-2" style="font-family: 'Georgia', serif;">Our Special Offers</h2>
        </div>

        <!-- Swiper Slider -->
        <div class="swiper specialOffers">
            <div class="swiper-wrapper">
                @foreach($deals as $deal)
                    <div class="swiper-slide">
                        <div class="card border-0 shadow rounded-4 overflow-hidden h-100">
                            <div class="row g-0 h-100">
                                <div class="col-md-5">
                                    <img src="{{ asset('storage/' . $deal->image) }}" class="img-fluid h-100 w-100 object-fit-cover" alt="{{ $deal->title }}">
                                </div>
                                <div class="col-md-7 bg-warning-subtle p-4 d-flex flex-column justify-content-center">
                                    <small class="">{{ $deal->category ?? 'Special Offer' }}</small>
                                    <h5 class="fw-bold my-2">{{ $deal->title }}</h5>
                                    <p class="">{{ $deal->description }}</p>
                                    
                                    @if(!empty($deal->features))
                                        <ul class="list-unstyled small mb-3">
                                            @foreach($deal->features as $feature)
                                                <li>✔ {{ $feature }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                    
                                    <p class="mb-0">
                                        @if($deal->original_price)
                                            <del class=" me-2">${{ number_format($deal->original_price, 2) }}</del>
                                        @endif
                                        <span class="fw-bold text-dark fs-5">
                                            ${{ number_format($deal->discounted_price, 2) }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Swiper Navigation -->
            <div class="d-flex justify-content-between mt-4">
                <div class="button swiper-button-prev text-white p-2 "></div>
                <div class="button swiper-button-next text-white p-2 "></div>
            </div>
        </div>
    </div>
</section>

<div class="scroll-container">
  <div class="scroll-content">
    <span>Burj Al Arab - 7 Star Luxury</span>
    <span>Atlantis The Palm - Waterpark Resort</span>
    <span>Jumeirah Beach Hotel - Sea View</span>
    <span>Rove Downtown - Budget Friendly</span>
    <span>Address Sky View - Infinity Pool</span>
    <span>Caesars Palace Dubai - Beachfront Luxury</span>
    <span>Sofitel Dubai The Palm - Tropical Vibes</span>
    <span>W Dubai - The Palm - Party Vibe</span>
    <span>Mandarin Oriental Jumeira - Elegant Stay</span>
    <span>Grand Hyatt Dubai - City Luxury</span>
  </div>
</div>      

<section class="py-5 bg-light">
  <div class="container">
    <div class="section-title">
      <small class="text-uppercase " style="letter-spacing: 2px;">News & Blog</small>
      <h2 class="fw-bold">Our Latest News Feed</h2>
    </div>

    <div class="row g-4">
      @foreach($blogs as $blog)
        <div class="col-md-4">
          <div class="card h-100">
            <img src="{{ $blog->image ? asset('storage/' . $blog->image) : 'https://via.placeholder.com/400x280?text=No+Image' }}" class="card-img-top" alt="{{ $blog->title }}">
            <div class="card-body">
              
              {{-- Meta info --}}
              <div class="meta mb-2 " style="font-size: 0.9rem;">
                <span>{{ $blog->created_at->format('F d, Y') }}</span> •
                <span>{{ $blog->publisher ?? 'Unknown Author' }}</span> •
                <span>{{ $blog->views ?? 0 }} views</span> •
                <span>{{ $blog->category ? $blog->category->name : 'Uncategorized' }}</span>
              </div>
              
              <h5 class="card-title">{{ $blog->title }}</h5>
              
              <a href="{{ route('blog.detail', $blog->slug) }}" class="btn btn-sm btn-view mt-3">VIEW MORE</a>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div class="text-center mt-5">
      <a href="{{ route('blog.index') }}" class="btn btn-sm btn-view px-4 py-2">VIEW DETAILS</a>
    </div>
  </div>
</section>






@push('scripts')



        
@endpush


@endsection

