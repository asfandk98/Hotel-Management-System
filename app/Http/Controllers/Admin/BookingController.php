<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\Booking;
use App\Models\BlockedDate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmation;
use App\Mail\AdminBookingAlert;
use App\Models\Room; 

class BookingController extends Controller
{
 public function store(Request $request)
{
    // Step 1: Validate input
    $validated = $request->validate([
        'room_id'   => 'required|integer|exists:rooms,id',
        'checkin'   => 'required|date',
        'checkout'  => 'required|date|after:checkin',
        'adults'    => 'required|integer|min:1',
        'children'  => 'nullable|integer|min:0',
        'name'      => 'required|string|max:255',
        'email'     => 'required|email|max:255',
        'phone'     => 'required|string|max:20',
    ]);

    

    // Step 2: Convert dates (in case input is MM/DD/YYYY format)
    $validated['checkin']  = date('Y-m-d', strtotime($validated['checkin']));
    $validated['checkout'] = date('Y-m-d', strtotime($validated['checkout']));

    // Step 3: Check for blocked dates
    $blockedConflict = BlockedDate::where('room_id', $validated['room_id'])
        ->whereBetween('date', [$validated['checkin'], $validated['checkout']])
        ->exists();

    if ($blockedConflict) {
        return back()->with('error', 'Selected dates include blocked days. Please choose other dates.');
    }

    // Step 4: Check for overlapping confirmed bookings
    $bookingConflict = Booking::where('room_id', $validated['room_id'])
        ->where('status', 'confirmed')
        ->where(function ($query) use ($validated) {
            $query->whereBetween('checkin', [$validated['checkin'], $validated['checkout']])
                  ->orWhereBetween('checkout', [$validated['checkin'], $validated['checkout']])
                  ->orWhere(function ($q) use ($validated) {
                      $q->where('checkin', '<=', $validated['checkin'])
                        ->where('checkout', '>=', $validated['checkout']);
                  });
        })
        ->exists();

    if ($bookingConflict) {
        return back()->with('error', 'Room is already booked on selected dates.');
    }

    // Step 5: Create the booking
    $booking = Booking::create($validated);

    // Step 6: Send confirmation emails (optional)
  try {
    $adminEmails = config('mail.admin_emails'); // this is an array from config

    // Send confirmation to user, BCC to admins
    Mail::to($booking->email)
        ->bcc($adminEmails)
        ->send(new BookingConfirmation($booking));

    \Log::info('Booking email sent to user and BCC to admins');
} catch (\Exception $e) {
    \Log::error('Booking email failed: ' . $e->getMessage());
}


    // Step 7: Return success response
    return redirect()->back()->with('success', 'Booking submitted! Await confirmation.');
}

    public function index()
    {
        $bookings = Booking::with('room')->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function confirm($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => 'confirmed']);
        return back()->with('success', 'Booking confirmed.');
    }

    public function cancel($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => 'cancelled']);
        return back()->with('success', 'Booking cancelled.');
    }

    public function checkAvailability(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'checkin' => 'required|date',
            'checkout' => 'required|date|after:checkin',
        ]);

        $conflict = BlockedDate::where('room_id', $request->room_id)
            ->whereBetween('date', [$request->checkin, $request->checkout])
            ->exists();

        $bookingConflict = Booking::where('room_id', $request->room_id)
            ->where('status', 'confirmed')
            ->where(function ($query) use ($request) {
                $query->whereBetween('checkin', [$request->checkin, $request->checkout])
                      ->orWhereBetween('checkout', [$request->checkin, $request->checkout])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('checkin', '<=', $request->checkin)
                            ->where('checkout', '>=', $request->checkout);
                      });
            })
            ->exists();

        return response()->json(['available' => !($conflict || $bookingConflict)]);
    }
}
