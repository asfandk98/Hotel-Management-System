@extends('layouts.master')

@section('title', 'News Grid')

@section('content')

<!-- Hero Section -->
<section class="bg-dark text-white py-5 position-relative"
         style="background-image: url('{{ asset('assets/images/herosection/breadcrumb.jpg') }}'); background-size: cover; background-position: center;">
    
    <div class="container position-relative" style="z-index: 3;">
        <h1 class="display-4">News Grid</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 m-0">
                <li class="breadcrumb-item"><a href="/" class="text-white">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">News Grid</li>
            </ol>
        </nav>
    </div>

    <img src="{{ asset('assets/images/herosection/bottom-shape2.png') }}" alt="Wave Shape"
         style="position: absolute; bottom: -1px; left: 0; width: 100%; z-index: 2;">
</section>

<!-- Blog Grid -->
<section class="py-5 bg-white text-dark">
    <div class="container">
        <div class="row">
            @foreach($blogs as $blog)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="{{ $blog->image ? asset('storage/'.$blog->image) : 'https://via.placeholder.com/400x280?text=No+Image' }}" 
                             class="card-img-top" 
                             alt="{{ $blog->title }}">
                        <div class="card-body">
                            <p class="mb-1 text-dark">
                                <i class="fa fa-calendar me-1"></i> {{ $blog->created_at->format('F d, Y') }} 
                                <span class="ms-3">• {{ $blog->publisher ?? 'Admin' }}</span>
                                <span class="ms-3">• {{ $blog->views ?? 0 }} Views</span>
                            </p>
                            <h5 class="card-title">{{ $blog->title }}</h5>
                            <a href="{{ route('blog.detail', $blog->slug) }}" class="btn btn-sm btn-outline-dark mt-3">Read More</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
