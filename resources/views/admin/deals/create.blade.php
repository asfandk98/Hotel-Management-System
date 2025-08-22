@extends('admin.layouts.master')
@section('title', 'Add Deal')
@section('content')
<h1>Add Deal</h1>

<form action="{{ route('admin.deals.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    @include('admin.deals.form', ['deal' => null])

    <button type="submit" class="btn btn-primary">Save</button>
</form>
@endsection
