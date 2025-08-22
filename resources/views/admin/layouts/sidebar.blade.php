<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <h5 class="text-center mb-4">Admin Panel</h5>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('admin.blogs.index') }}"><i class="bi bi-pencil-square"></i> Blog</a>

  @php
                $pendingCommentsCount = \App\Models\Comment::where('status', 0)->count();
            @endphp
            <a href="{{ route('admin.comments.index') }}" class="{{ request()->is('admin/comments*') ? 'active' : '' }}">
                <i class="bi bi-chat-left-text"></i> Comments
                @if($pendingCommentsCount > 0)
                    <span class="badge bg-danger">{{ $pendingCommentsCount }}</span>
                @endif
            </a>



            
            <a href="{{ route('admin.categories.index') }}"><i class="bi bi-folder"></i> Categories</a> {{-- ✅ NEW ITEM --}}
            <a href="{{ route('admin.hotels.index') }}">
    <i class="bi bi-building"></i> Hotels
</a>

            <a href="{{ route('admin.rooms.index') }}">Rooms</a>
            @if(isset($room))
    <a href="{{ route('admin.rooms.calendar', $room->id) }}"> <i class="bi bi-house-door"></i> Manage Blocked Dates</a>
@endif
            <a href="{{ route('admin.bookings.index') }}"><i class="bi bi-calendar-check"></i> Bookings</a>
          <a href="{{ route('admin.deals.index') }}" class="{{ request()->is('admin/deals*') ? 'active' : '' }}">
    <i class="bi bi-tag"></i> Deals
</a>
<a href="{{ route('admin.hero.index') }}" class="{{ request()->is('admin/hero*') ? 'active' : '' }}">
    <i class="bi bi-images"></i> Hero Slider
</a>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
    @csrf
    <a href="#" onclick="event.preventDefault(); this.closest('form').submit();" class="text-decoration-none text-white d-block px-3 py-2">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</form>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            @yield('content')
        </div>
    </div>
</div>