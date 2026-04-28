@extends('layouts.app')

@section('content')
<h2>Edit Product</h2>

<form action="/products/{{ $data->products_id }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $data->name }}">
    <input type="number" name="price" value="{{ $data->price }}">
    <input type="number" name="stock" value="{{ $data->stock }}">

    <select name="categories_id">
        @foreach($categories as $cat)
            <option value="{{ $cat->categories_id }}"
                {{ $data->categories_id == $cat->categories_id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    <button>Update</button>
</form>
@endsection