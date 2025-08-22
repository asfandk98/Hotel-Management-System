@extends('admin.layouts.master')
@section('title', 'Add Hero Slide')

@section('content')
<h2>Add Hero Slide</h2>

<form action="{{ route('admin.hero.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    @include('admin.hero.form', ['hero' => null])

    <button type="submit" class="btn btn-success mt-3">Create Slide</button>
</form>
@endsection
