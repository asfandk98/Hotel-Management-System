@extends('admin.layouts.master')
@section('title', 'Edit Deal')
@section('content')
<h1>Edit Deal</h1>

<form action="{{ route('admin.deals.update', $deal->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @include('admin.deals.form', ['deal' => $deal])

    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection
