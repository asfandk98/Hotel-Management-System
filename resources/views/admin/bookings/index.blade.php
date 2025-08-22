@extends('admin.layouts.master')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">All Bookings</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Hotel + Room Name</th>
                <th>Name</th>
                <th>Check-In</th>
                <th>Check-Out</th>
                <th>Adults</th>
                <th>Children</th>
                <th>Status</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
            <tr>
                <td>{{ $booking->id }}</td>
               <td>
    {{ $booking->room->hotel->name ?? 'N/A' }}<br>
    <small class="text-muted">{{ $booking->room->title ?? 'N/A' }}</small>
</td>
                <td>{{ $booking->name }}</td>
                <td>{{ $booking->checkin }}</td>
                <td>{{ $booking->checkout }}</td>
                <td>{{ $booking->adults }}</td>
                <td>{{ $booking->children }}</td>
                <td>
                    @if($booking->status == 'pending')
                        <span class="badge bg-warning text-dark">Pending</span>
                    @elseif($booking->status == 'confirmed')
                        <span class="badge bg-success">Confirmed</span>
                    @elseif($booking->status == 'cancelled')
                        <span class="badge bg-danger">Cancelled</span>
                    @endif
                </td>
                <td>{{ $booking->phone }}</td>
                <td>{{ $booking->email }}</td>
                <td>
                    @if($booking->status == 'pending')
                        <form action="{{ route('admin.bookings.confirm', $booking->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-success">Confirm</button>
                        </form>
                        <form action="{{ route('admin.bookings.cancel', $booking->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-danger">Cancel</button>
                        </form>
                    @else
                        <em class="text-muted">No actions</em>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
