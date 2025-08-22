<?php

namespace App\Http\Controllers;
use App\Models\Room;
use App\Models\Hotel;
use App\Models\Blog;
  use App\Models\Deal; // Make sure you import this
use Illuminate\Http\Request;

class PageController extends Controller
{


public function home()
{
    $hotels = Hotel::all();
    $rooms = Room::with('hotel')->get(); // All rooms with their hotel
    $blogs = Blog::where('is_live', true)->latest()->take(3)->get();
    $deals = Deal::latest()->take(5)->get(); // Latest 5 deals

    return view('pages.index', compact('hotels', 'rooms', 'blogs', 'deals'));
}

public function about()
{
    return view('pages.about'); // Make sure your Blade file is at resources/views/pages/about.blade.php
}

    public function blog()
    {
          $blogs = Blog::where('is_live', true)->latest()->get();
        return view('pages.blog', compact('blogs'));
    }

  public function blogdetail($slug)
    {
        $blog = Blog::where('slug', $slug)->where('is_live', true)->firstOrFail();

        return view('pages.blog-detail', compact('blog'));
    }

public function bookRoom($hotel, $checkin = null, $checkout = null)
{
    // $hotel param is ID or name? Your route sends hotel ID, so treat accordingly:
    // If hotel is an ID:
    $room = Room::find($hotel);

    if (!$room) {
        return redirect()->route('home')->with('error', 'Hotel not found.');
    }

    // get query params if not passed via route:
    if (!$checkin) {
        $checkin = request()->query('checkin');
    }
    if (!$checkout) {
        $checkout = request()->query('checkout');
    }

    return view('pages.booking', compact('room', 'checkin', 'checkout'));
}
public function room()
{
  $rooms = Room::where('status', 'active')->get();   // get all rooms from DB
    return view('pages.room', compact('rooms'));  // pass $rooms to view
}
//     public function show($slug)
// {
//     $room = Room::where('slug', $slug)->firstOrFail();
//     return view('rooms.show', compact('room'));
// }

public function showHotelRooms($hotelId)
{
    $hotel = Hotel::with('rooms')->findOrFail($hotelId);



    return view('pages.hotel-rooms', compact('hotel'));
}
public function showDetails($id)
{
    $room = Room::findOrFail($id);
    return view('pages.roomdetails', compact('room'));
}

}
