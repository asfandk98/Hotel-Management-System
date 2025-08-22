<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelImage; // Assuming you have this model
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HotelController extends Controller
{
    public function index()
    {
        $hotels = Hotel::all();
        return view('admin.hotels.index', compact('hotels'));
    }
    
    public function show($slug, Request $request)
    {
        $checkin = $request->query('checkin');
        $checkout = $request->query('checkout');
        $adults = $request->query('adults');
        $roomType = $request->query('type');

        $hotel = Hotel::where('slug', $slug)->firstOrFail();

        return view('pages.hotel-detail', compact('hotel', 'checkin', 'checkout', 'adults', 'roomType'));
    }

    public function create()
    {
        return view('admin.hotels.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'location'   => 'nullable|string|max:255',
            'description'=> 'nullable|string',
            'amenities'  => 'nullable|string',
            'images.*'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // validation for each image
        ]);

        DB::beginTransaction();

        try {
            $data = $request->only('name', 'location', 'description');
            $data['slug'] = Str::slug($data['name']);

            $amenities = $request->input('amenities');
            $data['amenities'] = $amenities ? array_map('trim', explode(',', $amenities)) : [];

            $hotel = Hotel::create($data);

            // Handle multiple images upload
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('hotel_images', 'public');

                    // Save each image record linked to hotel
                    HotelImage::create([
                        'hotel_id' => $hotel->id,
                        'image_path' => $path,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.hotels.index')->with('success', 'Hotel added successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Failed to add hotel: ' . $e->getMessage()])->withInput();
        }
    }

    public function edit(Hotel $hotel)
    {
        return view('admin.hotels.edit', compact('hotel'));
    }

    public function update(Request $request, Hotel $hotel)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'location'   => 'nullable|string|max:255',
            'description'=> 'nullable|string',
            'amenities'  => 'nullable|string',
            'images.*'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        DB::beginTransaction();

        try {
            $data = $request->only('name', 'location', 'description');
            $data['slug'] = Str::slug($data['name']);

            $amenities = $request->input('amenities');
            $data['amenities'] = $amenities ? array_map('trim', explode(',', $amenities)) : [];

            $hotel->update($data);

            // Handle new images upload if any
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('hotel_images', 'public');

                    HotelImage::create([
                        'hotel_id' => $hotel->id,
                        'image_path' => $path,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.hotels.index')->with('success', 'Hotel updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Failed to update hotel: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(Hotel $hotel)
    {
        // Optionally, delete related images from storage and db here.

        $hotel->delete();

        return redirect()->route('admin.hotels.index')->with('success', 'Hotel deleted successfully');
    }
}
