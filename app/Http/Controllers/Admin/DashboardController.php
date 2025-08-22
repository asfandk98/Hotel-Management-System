<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\AdminNote;
use App\Models\Room;
use App\Models\Booking;
use Carbon\Carbon;
use App\Models\Blog;
use App\Models\Comment;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalRooms = Room::count();
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $adminNote = AdminNote::latest()->first();
        $recentBookings = Booking::with('user', 'room')->latest()->take(5)->get();
         $totalBlogs = Blog::count();
    $liveBlogsCount = Blog::where('is_live', true)->count();  // <--- added


    // Comment counts
    $approvedCommentsCount = Comment::where('status', Comment::STATUS_APPROVED)->count();
    $pendingCommentsCount = Comment::where('status', Comment::STATUS_PENDING)->count();

        // Bookings per month (last 6 months)
        $bookingsByMonth = Booking::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy('month')
            ->get();

        $months = [];
        $totals = [];

        foreach (range(0, 5) as $i) {
            $monthName = Carbon::now()->subMonths($i)->format('F');
            $monthNumber = Carbon::now()->subMonths($i)->format('n');
            $count = $bookingsByMonth->firstWhere('month', $monthNumber)->total ?? 0;

            array_unshift($months, $monthName);
            array_unshift($totals, $count);
        }

        // Bookings by status
        $bookingsByStatus = Booking::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Bookings by room (top 5)
// Bookings by room with hotel name (top 5)
$bookingsByRoom = Booking::with('room.hotel')
    ->selectRaw('room_id, COUNT(*) as total')
    ->groupBy('room_id')
    ->orderByDesc('total')
    ->take(5)
    ->get()
    ->mapWithKeys(function ($booking) {
        $room = $booking->room;
        $hotel = $room->hotel ?? null;
        $label = $room && $hotel
            ? "{$room->title} ({$hotel->name})"
            : ($room->title ?? 'Unknown Room');
        return [$label => $booking->total];
    });

        return view('admin.dashboard', compact(
            'totalRooms',
            'totalBookings',
            'pendingBookings',
            'adminNote',
            'recentBookings',
            'months',
            'totals',
            'bookingsByStatus',
            'bookingsByRoom',
            'totalBlogs',
            'liveBlogsCount',
            'approvedCommentsCount',
             'pendingCommentsCount'
        ));
    }
}