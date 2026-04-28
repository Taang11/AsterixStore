@extends('layouts.app')

@section('content')
<h2>Tambah Category</h2>

<form action="/categories" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nama kategori">
    <button>Simpan</button>
</form>
@endsection