@extends('layouts.app')

@section('content')
<h2>Alamat</h2>

<a href="/addresses/create">Tambah</a>

@foreach($addresses as $a)
    <p>
        {{ $a->province }} - {{ $a->city }}

        <a href="/addresses/{{ $a->addresses_id }}/edit">Edit</a>

        <form action="/addresses/{{ $a->addresses_id }}" method="POST">
            @csrf
            @method('DELETE')
            <button>Hapus</button>
        </form>
    </p>
@endforeach
@endsection