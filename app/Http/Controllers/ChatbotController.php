<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\BlockedDate;

class ChatbotController extends Controller
{
    public function index()
    {
        return view('chatbot.index');
    }

    public function handleMessage(Request $request)
    {
        $message = strtolower(trim($request->message));
        $session = session();

        // Restart conversation
        if (in_array($message, ['restart', 'start over', 'reset'])) {
            $session->flush();
            return response()->json(['reply' => "✅ Conversation restarted. You can say 'hotels' to start again."]);
        }

        // Initial: Show hotels list
        if (in_array($message, ['hotel', 'hotels'])) {
            $hotels = Hotel::take(5)->get();
            if ($hotels->isEmpty()) {
                return response()->json(['reply' => "🏨 No hotels found at the moment."]);
            }

            $session->put('step', 'select_hotel');
            $session->put('hotels', $hotels);

            $response = "🏨 Here are some hotels:\n";
            foreach ($hotels as $index => $hotel) {
                $response .= ($index + 1) . ". " . $hotel->name . " - " . $hotel->location . "\n";
            }
            $response .= "\nReply with the number to select a hotel.";

            return response()->json(['reply' => $response]);
        }

        // Hotel selection
        if ($session->get('step') === 'select_hotel' && is_numeric($message)) {
            $hotels = $session->get('hotels');
            $index = (int)$message - 1;

            if (isset($hotels[$index])) {
                $hotel = $hotels[$index];
                $session->put('selected_hotel_id', $hotel->id);
                $session->put('step', 'hotel_action');

                return response()->json([
                    'reply' => "You selected: {$hotel->name}. Would you like to:\n1. Book this hotel\n2. Find budget-friendly rooms?\n\nReply with 1 or 2."
                ]);
            } else {
                return response()->json(['reply' => "Invalid selection. Please reply with a valid hotel number."]);
            }
        }

        // Hotel action choice
        if ($session->get('step') === 'hotel_action') {
            if ($message === '1') {
                $session->put('step', 'collect_checkin');
                return response()->json(['reply' => "Great! When do you want to check in? (format: YYYY-MM-DD)"]);
            } elseif ($message === '2') {
                $session->put('step', 'enter_budget');
                return response()->json(['reply' => "Please enter your budget range like 100-300."]);
            } else {
                return response()->json(['reply' => "Please reply with 1 or 2."]);
            }
        }

        // Budget range search (works for hotel or all hotels)
        if (preg_match('/^(\d{2,5})\s*-\s*(\d{2,5})$/', $message, $matches)) {
            $min = $matches[1];
            $max = $matches[2];
            $hotelId = $session->get('selected_hotel_id');

            if ($hotelId) {
                $rooms = Room::where('hotel_id', $hotelId)
                    ->whereBetween('price', [$min, $max])
                    ->take(5)
                    ->get();
            } else {
                $rooms = Room::whereBetween('price', [$min, $max])
                    ->with('hotel')
                    ->take(5)
                    ->get();
            }

            if ($rooms->isEmpty()) {
                return response()->json(['reply' => "😔 No rooms found in the range AED $min - $max."]);
            }

            $session->put('selected_rooms', $rooms);
            $session->put('step', 'showing_rooms');

            $response = "💸 Rooms in AED $min - $max:\n";
            foreach ($rooms as $i => $room) {
                $hotelName = $room->hotel->name ?? 'Unknown Hotel';
                $response .= ($i + 1) . ". {$room->title} ({$hotelName}) - AED {$room->price}\n";
            }
            $response .= "\nReply with the number to book a room.";

            return response()->json(['reply' => $response]);
        }

        // Check-in date
        if ($session->get('step') === 'collect_checkin') {
            if (strtotime($message)) {
                $session->put('checkin', $message);
                $session->put('step', 'collect_checkout');
                return response()->json(['reply' => "Check-out date? (format: YYYY-MM-DD)"]);
            } else {
                return response()->json(['reply' => "Please enter a valid check-in date in YYYY-MM-DD format."]);
            }
        }

        // Check-out date + blocked date validation
        if ($session->get('step') === 'collect_checkout') {
            if (strtotime($message)) {
                $checkin = $session->get('checkin');
                $checkout = $message;

                if (strtotime($checkout) <= strtotime($checkin)) {
                    return response()->json(['reply' => "Check-out date must be after check-in date."]);
                }

                $roomId = $session->get('selected_room_id');

                if (!$roomId) {
                    $hotelId = $session->get('selected_hotel_id');
                    $room = Room::where('hotel_id', $hotelId)->first();
                    if (!$room) {
                        return response()->json(['reply' => "No rooms available for this hotel to book. Please restart."]);
                    }
                    $roomId = $room->id;
                    $session->put('selected_room_id', $roomId);
                }

                $blockedDates = BlockedDate::where('room_id', $roomId)
                    ->whereBetween('date', [$checkin, $checkout])
                    ->exists();

                if ($blockedDates) {
                    return response()->json(['reply' => "🚫 Sorry, the selected dates are not available. Please choose different dates."]);
                }

                $session->put('checkout', $checkout);
                $session->put('step', 'collect_adults');
                return response()->json(['reply' => "How many adults?"]);
            } else {
                return response()->json(['reply' => "Please enter a valid check-out date in YYYY-MM-DD format."]);
            }
        }

        // Adults
        if ($session->get('step') === 'collect_adults') {
            if (is_numeric($message) && (int)$message > 0) {
                $session->put('adults', (int)$message);
                $session->put('step', 'collect_children');
                return response()->json(['reply' => "How many children? (Enter 0 if none)"]);
            } else {
                return response()->json(['reply' => "Please enter a valid number of adults."]);
            }
        }

        // Children
        if ($session->get('step') === 'collect_children') {
            if (is_numeric($message) && (int)$message >= 0) {
                $session->put('children', (int)$message);
                $session->put('step', 'collect_name');
                return response()->json(['reply' => "Your full name please?"]);
            } else {
                return response()->json(['reply' => "Please enter a valid number of children."]);
            }
        }

        // Name
        if ($session->get('step') === 'collect_name') {
            if (strlen($message) < 2) {
                return response()->json(['reply' => "Please enter a valid full name."]);
            }
            $session->put('name', $message);
            $session->put('step', 'collect_email');
            return response()->json(['reply' => "Your email address please?"]);
        }

        // Email
        if ($session->get('step') === 'collect_email') {
            if (filter_var($message, FILTER_VALIDATE_EMAIL)) {
                $session->put('email', $message);
                $session->put('step', 'collect_phone');
                return response()->json(['reply' => "Phone number please? (e.g. +971501234567)"]);
            } else {
                return response()->json(['reply' => "Please enter a valid email address."]);
            }
        }

        // Phone
        if ($session->get('step') === 'collect_phone') {
            $cleanPhone = preg_replace('/[\s\-\(\)]/', '', $message);

            if (!preg_match('/^(\+971|971|05)\d{7,9}$/', $cleanPhone)) {
                return response()->json(['reply' => "📱 Please enter a valid phone number starting with +971, 971, or 05 followed by 7-9 digits."]);
            }

            $session->put('phone', $cleanPhone);

            $roomId = $session->get('selected_room_id');
            if (!$roomId) {
                return response()->json(['reply' => "⚠️ Missing room info. Please restart booking by typing 'restart'."]);
            }

            $url = route('rooms.details', ['id' => $roomId]) . '?' . http_build_query([
                'checkin'  => $session->get('checkin'),
                'checkout' => $session->get('checkout'),
                'adults'   => $session->get('adults'),
                'children' => $session->get('children'),
                'name'     => $session->get('name'),
                'email'    => $session->get('email'),
                'phone'    => $cleanPhone,
            ]);

            $session->flush();

            return response()->json(['reply' => "🎉 You're all set! Please confirm your booking here:\n<a href='{$url}' target='_blank'>Complete Booking</a>"]);
        }

        // Fallback
        return response()->json(['reply' => "❓ Sorry, I didn't understand that. Please try again or type 'hotels' to see options."]);
    }
}
