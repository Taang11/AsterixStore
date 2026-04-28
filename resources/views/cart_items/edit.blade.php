@extends('layouts.app')

@section('content')
<h2>Edit Cart</h2>

<form action="/cart_items/{{ $item->cart_items_id }}" method="POST">
    @csrf
    @method('PUT')

    <input type="number" name="quantity" value="{{ $item->quantity }}">
    <button>Update</button>
</form>
@endsection