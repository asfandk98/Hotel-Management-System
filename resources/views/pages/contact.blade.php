@extends('layouts.master')

@section('content')


<style>
   
    body{
        background-color: #fff !important;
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
.text-muted{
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

</style>

<section class="text-white py-5 position-relative"
         style="background-image: url('{{ asset('assets/images/herosection/breadcrumb.jpg') }}'); background-size: cover; background-position: center;">
    
    <div class="container position-relative" style="z-index: 3;">
        <h1 class="display-4">Contact Us</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 m-0">
                <li class="breadcrumb-item"><a href="/" class="text-white">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">contact us</li>
            </ol>
        </nav>
    </div>

    <!-- Wave Shape -->
    <img src="{{ asset('assets/images/herosection/bottom-shape2.png') }}" alt="Wave Shape"
         style="position: absolute; bottom: -1px; left: 0; width: 100%; z-index: 2;">
</section>

<div class="container my-5">
    <h2 class="text-center mb-4">Ready To Contact Us</h2>
    <div class="row">
        <!-- Contact Info -->
        <div class="col-md-4 text-dark">
            <div class="mb-4">
                <div class="p-3 bg-light rounded shadow d-flex align-items-center">
                    <div class="p-3 rounded-circle text-white me-3" style="background-color: #AA8453;">
                        <i class="bi bi-geo-alt-fill fs-4"></i>
                    </div>
                    <div>
                        <h5 class="mb-1">Location</h5>
                        <p class="mb-0">HDS TOWER JLT, DUBAI</p>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <div class="p-3 bg-light rounded shadow d-flex align-items-center">
                    <div class="p-3 rounded-circle text-white me-3" style="background-color: #AA8453;">
                        <i class="bi bi-envelope-fill fs-4"></i>
                    </div>
                    <div>
                        <h5 class="mb-1">Email Address</h5>
                        <p class="mb-0">Inquire@cheapdubaihotels.Com</p>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <div class="p-3 bg-light rounded shadow d-flex align-items-center">
                    <div class="p-3 rounded-circle text-white me-3" style="background-color: #AA8453;">
                        <i class="bi bi-telephone-fill fs-4"></i>
                    </div>
                    <div>
                        <h5 class="mb-1">Phone No</h5>
                        <p class="mb-0">+971 50 247 7593 / +971 4 447 3839</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-md-8 text-dark">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('contact.send') }}" method="POST" class="p-4 bg-light rounded shadow">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Your Name</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Your Name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Your Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Your Email" required>
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Your Message</label>
                    <textarea name="message" id="message" rows="5" class="form-control" placeholder="Type Your Message" required></textarea>
                </div>
                <button type="submit" class="btn text-white px-4" style="background-color: #AA8453;">Send Message</button>
            </form>
        </div>
    </div>
</div>



@endsection
