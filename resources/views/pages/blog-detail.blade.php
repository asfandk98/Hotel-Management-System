@extends('layouts.master')

@section('title', $blog->title)

@section('content')

<!-- Hero Section -->
<section class="bg-dark text-white py-5" style="background-image: url('{{ $blog->image ? asset('storage/' . $blog->image) : asset('images/blog/blog-banner.jpg') }}'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="display-4">{{ $blog->title }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb text-white">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ $blog->title }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Blog Content -->
<section class="py-5 bg-white text-dark">
    <div class="container">
        <div class="row">
            <!-- Blog Main Content -->
            <div class="col-lg-8 mb-4">
                @if($blog->image)
                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="img-fluid rounded mb-4">
                @endif

                <h2 class="mb-3">{{ $blog->title }}</h2>
                {!! $blog->content !!}

                <!-- Tags -->
                <div class="my-4">
                    <strong>Tags:</strong>
                    @foreach($blog->tags as $tag)
                        <span class="badge bg-light border text-dark me-2">{{ $tag->name }}</span>
                    @endforeach
                </div>

<!-- Comments Section -->
<div class="mt-5">

    @php
        use App\Models\Comment;

        // Approved comments
        $approvedComments = $blog->comments->where('status', Comment::STATUS_APPROVED);

        // Visitor email from session
        $visitorEmail = session('visitor_email') ?? null;

        // Pending comment for current visitor
        $pendingComments = $blog->comments
            ->where('status', Comment::STATUS_PENDING)
            ->where('email', $visitorEmail);
    @endphp

    <h4 class="mb-4">
        {{ $approvedComments->count() }} Comment{{ $approvedComments->count() != 1 ? 's' : '' }}
    </h4>

    {{-- Approved Comments --}}
    @if($approvedComments->count() > 0)
        @foreach($approvedComments as $comment)
            <div class="d-flex mb-4">
                @php
                    $gravatar = 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($comment->email))) . '?s=60&d=mp';
                @endphp
                <img src="{{ $gravatar }}" alt="{{ $comment->name }}" class="rounded-circle me-3" style="width: 60px; height: 60px;">
                <div>
                    <h6 class="mb-0">{{ $comment->name }}</h6>
                    <small>{{ $comment->created_at->format('F d, Y \a\t h:i a') }}</small>
                    <p class="mb-1 mt-2">{{ $comment->message }}</p>
                </div>
            </div>
        @endforeach
    @else
        <p>No comments yet. Be the first to comment!</p>
    @endif

    {{-- Pending Comments for current visitor --}}
    @if($pendingComments->count() > 0)
        @foreach($pendingComments as $comment)
            <div class="d-flex mb-4">
                @php
                    $gravatar = 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($comment->email))) . '?s=60&d=mp';
                @endphp
                <img src="{{ $gravatar }}" alt="{{ $comment->name }}" class="rounded-circle me-3" style="width: 60px; height: 60px;">
                <div>
                    <h6 class="mb-0">{{ $comment->name }}</h6>
                    <small>{{ $comment->created_at->format('F d, Y \a\t h:i a') }}</small>
                    <p class="mb-1 mt-2 text-muted"><em>Your comment is waiting for admin approval</em></p>
                </div>
            </div>
        @endforeach
    @endif

</div>

                <!-- Comment Form -->
                <div class="bg-light p-4 rounded">
                    <h5 class="mb-4">Leave A Comment</h5>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('blog.comment', $blog->id) }}">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Your Name*</label>
                                <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Your Email*</label>
                                <input type="email" name="email" class="form-control" id="email" placeholder="Your Email" value="{{ old('email') }}" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message*</label>
                            <textarea name="message" class="form-control" id="message" rows="5" placeholder="Type your message" required>{{ old('message') }}</textarea>
                        </div>
                        <button type="submit" class="btn text-white" style="background-color: #AA8453;">Post Comment</button>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Categories -->
                <div class="bg-light p-4 rounded mb-4">
                    <h5 class="mb-4">All Categories</h5>
                    <ul class="list-group list-group-flush">
                        @foreach(App\Models\Category::all() as $category)
                        <li class="list-group-item d-flex justify-content-between">
                            {{ $category->name }}
                            <span class="badge bg-dark">{{ $category->blogs()->count() }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Recent Posts -->
                <div class="bg-light p-4 rounded mb-4">
                    <h5 class="mb-4">Recent Posts</h5>
                    @foreach(App\Models\Blog::latest()->take(3)->get() as $recent)
                    <div class="d-flex mb-3">
                        <img src="{{ $recent->image ? asset('storage/' . $recent->image) : asset('images/blog/thumb-default.jpg') }}" class="rounded me-3" style="width: 70px; height: 70px; object-fit: cover;">
                        <div>
                            <h6 class="mb-0">{{ $recent->title }}</h6>
                            <small class="text-muted">{{ $recent->created_at->format('F d, Y') }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Tags -->
                <div class="bg-light p-4 rounded">
                    <h5 class="mb-4">Popular Tags</h5>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach(App\Models\Tag::all() as $tag)
                        <span class="badge bg-light border text-dark">{{ $tag->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
