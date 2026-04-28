@extends('layouts.app')

@section('content')
<h2>Edit Category</h2>

<form action="/categories/{{ $data->categories_id }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="name" value="{{ $data->name }}">
    <button>Update</button>
</form>
@endsection