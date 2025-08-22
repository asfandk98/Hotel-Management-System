<h2>New Booking Received</h2>
<p>Name: {{ $booking->name }}</p>
<p>Email: {{ $booking->email }}</p>
<p>Room: {{ $booking->room->title }} <br> Hotel: {{ $booking->room->hotel->name }}</p>
<p>Check-in: {{ $booking->checkin }} <br> Check-out: {{ $booking->checkout }}</p>
<p>Status: {{ $booking->status }}</p>
