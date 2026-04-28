@extends('layouts.app')

@section('content')
<h2>Edit Alamat</h2>

<form action="/addresses/{{ $data->addresses_id }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="province" value="{{ $data->province }}">
    <input type="text" name="city" value="{{ $data->city }}">
    <input type="text" name="district" value="{{ $data->district }}">
    <input type="text" name="detail_address" value="{{ $data->detail_address }}">

    <button>Update</button>
</form>
@endsection