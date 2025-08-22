<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\BlockedDateController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\BlogController;
use App\Models\BlockedDate;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DealController;
use App\Http\Controllers\Admin\HeroSectionController;
use App\Http\Controllers\Admin\HotelController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\Admin\ChatAnalyticsController;
use App\Http\Controllers\Admin\CommentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/blog', [PageController::class, 'blog'])->name('blog.index');
Route::get('/blog/{slug}', [PageController::class, 'blogdetail'])->name('blog.detail');
Route::get('/rooms', [PageController::class, 'room'])->name('room');
// Route::get('/rooms/{slug}', [PageController::class, 'show'])->name('rooms.show');
Route::get('roomsdetail/{id}', [PageController::class, 'showDetails'])->name('rooms.details');





// Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.details');
Route::post('/blog/{id}/comment', [BlogController::class, 'comment'])->name('blog.comment');
Route::get('/check-blocked-dates', [ChatbotController::class, 'checkBlockedDates']);


Route::get('/rooms/{room}/blocked-dates', function ($roomId) {
    $dates = BlockedDate::where('room_id', $roomId)->pluck('date');

    return response()->json(
        $dates->map(function ($date) {
            return [
                'title' => 'Blocked',
                'start' => $date,
                'end' => $date,
                'color' => 'red',
                'display' => 'background',
            ];
        })
    );
})->name('rooms.blockedDates');

// chatbot
// Chatbot date range availability check
Route::get('/check-blocked-dates', function (Request $request) {
    $request->validate([
        'room_id'  => 'required|exists:rooms,id',
        'checkin'  => 'required|date',
        'checkout' => 'required|date|after:checkin',
    ]);

    $blocked = BlockedDate::where('room_id', $request->room_id)
        ->whereBetween('date', [$request->checkin, $request->checkout])
        ->exists();

    return response()->json([
        'blocked' => $blocked
    ]);
})->name('checkBlockedDates');

Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
// Normal user dashboard route
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('UserDashboard.dashboard');
    })->name('dashboard'); // ✅ Name must be "dashboard"
});

// contact route
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
// chat
Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
Route::post('/chatbot/message', [ChatbotController::class, 'handleMessage'])->name('chatbot.message');

// Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
//     Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
//      Route::resource('rooms', RoomController::class);
// });

// 🔹 NEW HOTEL ROUTES (Add these)
Route::get('/hotels', [PageController::class, 'listHotels'])->name('hotels.index');
Route::get('/hotel/{id}/rooms', [PageController::class, 'showHotelRooms'])->name('hotel.rooms');

// about us
Route::get('/about', [PageController::class, 'about'])->name('about');

Route::middleware(['auth', 'is_admin'])->prefix('admin')->as('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
     Route::post('/admin-note', [DashboardController::class, 'storeNote'])->name('note.store');
     Route::delete('/admin-note/{id}', [DashboardController::class, 'deleteNote'])->name('note.delete');
     Route::patch('rooms/{room}/toggle-status', [RoomController::class, 'toggleStatus'])->name('rooms.toggleStatus');
     Route::get('/rooms/{room}/calendar', [BlockedDateController::class, 'calendar'])->name('rooms.calendar');
    Route::post('/blocked-dates', [BlockedDateController::class, 'store'])->name('blocked-dates.store');
    Route::delete('/blocked-dates', [BlockedDateController::class, 'destroy'])->name('blocked-dates.destroy');
     Route::resource('rooms', RoomController::class); 
  Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('bookings/{id}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
    Route::post('bookings/{id}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::resource('blogs', AdminBlogController::class);
    // Admin Category Routes
    Route::resource('categories',CategoryController::class)->only(['index', 'create', 'store']);
     Route::resource('deals',DealController::class);
     Route::resource('admin/hero',HeroSectionController::class);
    Route::resource('hotels', HotelController::class);
    Route::get('hotels/{hotel}/rooms', [RoomController::class, 'roomsByHotel'])->name('hotels.rooms');
//    Route::get('/admin/chat-analytics', [ChatAnalyticsController::class, 'index'])->name('admin.chat.analytics');


    Route::get('comments', [CommentController::class, 'index'])->name('comments.index');
Route::get('comments/approve/{id}', [CommentController::class, 'approve'])->name('comments.approve');
Route::get('comments/decline/{id}', [CommentController::class, 'decline'])->name('comments.decline');
Route::delete('comments/{id}', [CommentController::class, 'destroy'])->name('comments.destroy');


});



require __DIR__.'/auth.php';



