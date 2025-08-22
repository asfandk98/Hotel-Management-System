@extends('admin.layouts.master')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Welcome to Admin Dashboard</h1>
    <p class="mb-4">This is the admin control panel. You can manage blogs, rooms, and bookings from here.</p>

    <!-- Summary Cards -->
    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Blogs</h5>
                    <p class="card-text fs-4">{{ $totalBlogs }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Rooms</h5>
                    <p class="card-text fs-4">{{ $totalRooms }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Bookings</h5>
                    <p class="card-text fs-4">{{ $totalBookings }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">Pending Bookings</h5>
                    <p class="card-text fs-4">{{ $pendingBookings }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
    <div class="card text-white bg-info mb-3">
        <div class="card-body">
            <h5 class="card-title">Published Blogs</h5>
            <p class="card-text fs-4">{{ $liveBlogsCount }}</p>
        </div>
    </div>
</div>

<div class="col-md-3">
    <div class="card text-white bg-info mb-3">
        <div class="card-body">
            <h5 class="card-title">Approved Comments</h5>
            <p class="card-text fs-4">{{ $approvedCommentsCount }}</p>
        </div>
    </div>
</div>

<div class="col-md-3">
    <div class="card text-white bg-secondary mb-3">
        <div class="card-body">
            <h5 class="card-title">Pending Comments</h5>
            <p class="card-text fs-4">{{ $pendingCommentsCount }}</p>
        </div>
    </div>
</div>

    <!-- Recent Bookings -->
   <!-- Recent Bookings -->
<div class="card mb-4">
    <div class="card-header">Recent Bookings</div>
    <div class="card-body">
        @if($recentBookings->isEmpty())
            <p>No recent bookings found.</p>
        @else
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Hotel Name</th>
                        <th>Room</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Status</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentBookings as $booking)
                        <tr>
                            <td>{{ $booking->name ?? 'N/A' }}</td>
                            <td>{{ $booking->room->title ?? 'N/A' }}</td>
                            <td>{{ $booking->checkin }}</td>
                            <td>{{ $booking->checkout }}</td>
                            <td>{{ ucfirst($booking->status) }}</td>
                            <td>{{ $booking->created_at->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

    <!-- Admin Notes -->
<!-- Admin Notes -->
<div class="card mb-4">
    <div class="card-header">Admin Notes</div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.note.store') }}">
            @csrf
            <div class="mb-3">
                <label for="note" class="form-label">Note</label>
                <textarea name="note" rows="4" class="form-control" id="note" placeholder="Write your note...">{{ old('note', $adminNote->note ?? '') }}</textarea>
                @error('note') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Save Note</button>
        </form>

   @if($adminNote)
    <div class="mt-3">
        <h6>Last Saved Note:</h6>
        <div class="border p-3 bg-light d-flex justify-content-between align-items-center">
            <div>{{ $adminNote->note }}</div>
            <form action="{{ route('admin.note.delete', $adminNote->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this note?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger ms-3">Delete</button>
            </form>
        </div>
    </div>
@endif
    </div>
</div>

  <!-- Booking Trends -->
<!-- Booking Trends -->
<div class="card mb-4">
    <div class="card-header">Booking Trends (Last 6 Months)</div>
    <div class="card-body">
        <canvas id="bookingChart" height="100"></canvas>
    </div>
</div>
<div class="row">
    <!-- Bookings by Status -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">Bookings by Status</div>
            <div class="card-body">
                <canvas id="statusChart" style="height:300px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Booked Rooms -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">Top 5 Booked Rooms</div>
            <div class="card-body">
                <canvas id="roomChart" style="height:300px;"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('bookingChart').getContext('2d');

    const bookingChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($months),
            datasets: [{
                label: 'Bookings',
                data: @json($totals),
                borderColor: 'rgba(54, 162, 235, 1)',
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderWidth: 2,
                tension: 0.3,
                fill: true,
                pointRadius: 4,
                pointHoverRadius: 6,
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    stepSize: 1
                }
            }
        }
    });


      // Bookings by Status (pie chart)
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'pie',
        data: {
            labels: @json($bookingsByStatus->keys()),
            datasets: [{
                label: 'Bookings',
                data: @json($bookingsByStatus->values()),
                backgroundColor: [
                    '#36A2EB', '#FF6384', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'
                ]
            }]
        },
        options: { responsive: true }
    });

    // Top Booked Rooms (bar chart)
    const roomCtx = document.getElementById('roomChart').getContext('2d');
    new Chart(roomCtx, {
        type: 'bar',
        data: {
            labels: @json($bookingsByRoom->keys()),
            datasets: [{
                label: 'Bookings',
                data: @json($bookingsByRoom->values()),
                backgroundColor: 'rgba(75, 192, 192, 0.6)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
</script>
@endpush