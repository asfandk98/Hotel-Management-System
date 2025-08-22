<h2>Booking Confirmed</h2>
<p>Dear {{ $booking->name }},</p>
<p>Your booking for <strong>{{ $booking->room->title }}</strong> at <strong>{{ $booking->room->hotel->name }}</strong> has been received.</p>
<p>Check-in: {{ $booking->checkin }} <br> Check-out: {{ $booking->checkout }}</p>
<p>We will contact you shortly. Thank you!</p>
