<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
  <div class="container">
  <a class="navbar-brand fw-bold text-warning d-flex align-items-center" href="{{ url('/') }}">
    <i class="bi bi-building me-2"></i>
    CHEAPDUBAIHOTELS
</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#arluxNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="arluxNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="{{ url('/') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/rooms') }}">Room</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/#partners') }}">Hotels</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/blog') }}">Blog</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact Us</a></li>
      </ul>
      <a href="{{ url('/contact') }}" class="btn btn-warning text-dark fw-semibold">Book Now</a>
    </div>
  </div>
</nav>

