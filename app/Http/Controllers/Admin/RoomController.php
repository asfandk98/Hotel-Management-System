<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Hotel;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    // Show all rooms grouped by hotel (optional)
    public function index()
    {
        $hotels = Hotel::with('rooms')->get();
        return view('admin.rooms.index', compact('hotels'));
    }

    // Fixed show method with Request injection
    public function show($id, Request $request)
    {
        $room = Room::with('hotel')->findOrFail($id);

        // Get query parameters for autofill if present
        $checkinPrefill = $request->query('checkin', '');
        $checkoutPrefill = $request->query('checkout', '');

        return view('rooms.show', compact('room', 'checkinPrefill', 'checkoutPrefill'));
    }

    // List rooms filtered by hotel (for Hotels → Rooms flow)
    public function roomsByHotel(Hotel $hotel)
    {
        $rooms = $hotel->rooms; 
        return view('admin.rooms.index_by_hotel', compact('hotel', 'rooms'));
    }

    public function create()
    {
        $hotels = Hotel::all();
        $categories = Category::all();
        return view('admin.rooms.create', compact('hotels', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'title' => 'required|string|max:255',
            'room_type' => 'required|string|max:255',
            'guests' => 'required|integer',
            'size' => 'required|string|max:255',
            'price' => 'required|numeric',
            'status' => 'required|string|in:active,inactive',
            'image' => 'nullable|image',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('rooms', 'public');
        }

        Room::create($validated);

        return redirect()->route('admin.rooms.index')->with('success', 'Room created successfully.');
    }

    public function edit(Room $room)
    {
        $hotels = Hotel::all();
        $categories = Category::all();

        return view('admin.rooms.edit', compact('room', 'hotels', 'categories'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'title' => 'required',
            'room_type' => 'required',
            'guests' => 'required|integer',
            'size' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image',
        ]);

        if ($request->hasFile('image')) {
            if ($room->image) Storage::disk('public')->delete($room->image);
            $validated['image'] = $request->file('image')->store('rooms', 'public');
        }

        $room->update($validated);

        return redirect()->route('admin.rooms.index')->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        if ($room->image) Storage::disk('public')->delete($room->image);
        $room->delete();
        return redirect()->route('admin.rooms.index')->with('success', 'Room deleted successfully.');
    }

    public function toggleStatus(Room $room)
    {
        $room->status = $room->status === 'active' ? 'blocked' : 'active';
        $room->save();

        return redirect()->back()->with('success', 'Room status updated.');
    }
}
