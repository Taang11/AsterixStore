@extends('layouts.app')

@section('content')
<h2>Categories</h2>

<form action="/categories" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nama kategori">
    <button type="submit">Tambah</button>
</form>

<hr>

@foreach($categories as $cat)
    <p>{{ $cat->name }}</p>
@endforeach
@endsection