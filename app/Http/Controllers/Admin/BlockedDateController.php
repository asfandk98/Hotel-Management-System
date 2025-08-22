<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlockedDate;
use App\Models\Room;

class BlockedDateController extends Controller
{
    public function calendar(Room $room)
    {
        $blockedDates = $room->blockedDates()->pluck('date');

        return view('admin.rooms.calendar', compact('room', 'blockedDates'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'date' => 'required|date',
        ]);

        BlockedDate::create($request->only('room_id', 'date'));

        return response()->json(['success' => true]);
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'date' => 'required|date',
        ]);

        BlockedDate::where('room_id', $request->room_id)
                   ->where('date', $request->date)
                   ->delete();

        return response()->json(['success' => true]);
    }
}
