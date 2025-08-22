@extends('admin.layouts.master')
@section('title', 'Edit Hero Slide')

@section('content')
<h2>Edit Hero Slide</h2>

<form action="{{ route('admin.hero.update', $hero->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @include('admin.hero.form', ['hero' => $hero])

    <button type="submit" class="btn btn-primary mt-3">Update Slide</button>
</form>
@endsection
