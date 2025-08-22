@extends('layouts.master')

@section('content')

@php
    $checkinPrefill = request()->query('checkin', '');
    $checkoutPrefill = request()->query('checkout', '');
@endphp

<style>
/* Your existing styles unchanged */
section.py-5 {
    background: #fff;
    color: #333333;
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

<!-- Add flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<section class="bg-dark text-white py-5 position-relative"
         style="background-image: url('{{ asset('assets/images/herosection/breadcrumb.jpg') }}'); background-size: cover; background-position: center;">

    <div class="container position-relative" style="z-index: 3;">
        <h1 class="display-4">Rooms & Suttes</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 m-0">
                <li class="breadcrumb-item"><a href="/" class="text-white">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Rooms & Suttes</li>
            </ol>
        </nav>
    </div>

    <!-- Wave Shape -->
    <img src="{{ asset('assets/images/herosection/bottom-shape2.png') }}" alt="Wave Shape"
         style="position: absolute; bottom: -1px; left: 0; width: 100%; z-index: 2;">
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">

            <!-- Left Content -->
            <div class="col-lg-8">
         <img src="{{ asset('storage/' . $room->image) }}" alt="Oceanview Deluxe Room" class="img-fluid rounded" />



                <h2 class="fw-bold mb-3">{{ $room->title }}</h2>
                <p class="small">
                    Hotel: <strong>{{ $room->hotel->name ?? 'Unknown' }}</strong>
                </p>

                <p>Designed with space, comfort, and convenience in mind, our Deluxe Family Room is perfect for families looking to enjoy a relaxing and memorable stay together.</p>

                <ul class="list-unstyled mt-4">
                    <li class="mb-2"><i class="bi bi-check-circle text-warning me-2"></i><strong>Check-In:</strong> From 8:30 AM - anytime</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-warning me-2"></i><strong>Check-Out:</strong> At any time starting 9:00 AM</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-warning me-2"></i><strong>Early Arrival:</strong> Contingent Upon Availability</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-warning me-2"></i><strong>Leave by:</strong> Midday</li>
                </ul>

                <h5 class="mt-5">Children and Additional Beds</h5>
                <p class="text-muted">Applications that don’t have Smooth data. Underwhelming quality outsourcing prior to open partnerships is unique. Effectively cultivate a variety of relationships while utilizing the new house café.</p>
            </div>

            <!-- Right Sidebar -->
            <div class="col-lg-4">
                <div class="bg-light p-4 rounded shadow-sm mb-4">
                    <h5 class="mb-3">Hotel Booking</h5>
                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="room_id" value="{{ $room->id }}">  <!-- fill dynamically -->

                      <div class="mb-3">
        <label for="checkin" class="form-label">Check-in Date</label>
        <input type="text" id="checkin" name="checkin" class="form-control" required autocomplete="off"
            value="{{ old('checkin', request()->query('checkin')) }}">
    </div>

    <div class="mb-3">
        <label for="checkout" class="form-label">Check-out Date</label>
        <input type="text" id="checkout" name="checkout" class="form-control" required autocomplete="off"
            value="{{ old('checkout', request()->query('checkout')) }}">
    </div>

    <div class="mb-3">
        <label for="adults" class="form-label">Adults</label>
        <select id="adults" name="adults" class="form-select" required>
            <option value="">Select Adults</option>
            @for ($i = 1; $i <= 4; $i++)
                <option value="{{ $i }}" {{ request()->query('adults') == $i ? 'selected' : '' }}>{{ $i }}</option>
            @endfor
        </select>
    </div>

    <div class="mb-3">
        <label for="children" class="form-label">Children</label>
        <select id="children" name="children" class="form-select">
            @for ($i = 0; $i <= 2; $i++)
                <option value="{{ $i }}" {{ request()->query('children') == $i ? 'selected' : '' }}>{{ $i }}</option>
            @endfor
        </select>
    </div>

    <div class="mb-3">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" id="name" name="name" class="form-control" required
            value="{{ old('name', request()->query('name')) }}">
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" id="email" name="email" class="form-control" required
            value="{{ old('email', request()->query('email')) }}">
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">Phone Number</label>
        <input type="text" id="phone" name="phone" class="form-control" required
            value="{{ old('phone', request()->query('phone')) }}">
    </div>
                        <button type="submit" class="btn w-100 text-white" style="background-color:#AA8453;">Book Now</button>
                    </form>

                    <!-- flatpickr + disabling blocked dates -->
                    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            fetch('{{ route('rooms.blockedDates', $room->id) }}')
                                .then(response => response.json())
                                .then(data => {
                                    const blockedDates = data.map(event => event.start);

                                    flatpickr("#checkin", {
                                        dateFormat: "Y-m-d",
                                        disable: blockedDates,
                                        minDate: "today",
                                        defaultDate: "{{ $checkinPrefill }}",
                                        onChange: function(selectedDates, dateStr, instance) {
                                            checkoutPicker.set('minDate', dateStr);
                                            if(checkoutPicker.input.value < dateStr){
                                                checkoutPicker.clear();
                                            }
                                        }
                                    });

                                    const checkoutPicker = flatpickr("#checkout", {
                                        dateFormat: "Y-m-d",
                                        disable: blockedDates,
                                        minDate: "today",
                                        defaultDate: "{{ $checkoutPrefill }}"
                                    });
                                });
                        });
                    </script>
                </div>

                <div class="bg-light p-4 rounded shadow-sm mb-4">
                    <h5 class="mb-3">Amenities</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-people me-2 text-warning"></i>2 - 5 Persons</li>
                        <li class="mb-2"><i class="bi bi-wifi me-2 text-warning"></i>Free WiFi Available</li>
                        <li class="mb-2"><i class="bi bi-car-front-fill me-2 text-warning"></i>Free Car Parking</li>
                        <li class="mb-2"><i class="bi bi-cup-hot me-2 text-warning"></i>Food & Drink</li>
                        <li class="mb-2"><i class="bi bi-aspect-ratio me-2 text-warning"></i>250 SQFT Rooms</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>



@endsection
