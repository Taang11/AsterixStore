@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Produk Kami</h1>
        <p class="text-base text-gray-500 mt-1">Temukan koleksi terbaik di katalog eksklusif kami.</p>
    </div>
    <a href="/products/create" class="inline-flex items-center px-5 py-2.5 border border-transparent rounded-lg shadow-md text-sm font-bold text-white bg-navy hover:bg-navy-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-navy transition-all transform hover:-translate-y-0.5">
        <svg class="mr-2 -ml-1 h-5 w-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        Produk Baru
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    @foreach($products as $p)
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-xl hover:shadow-navy/5 transition-all duration-300 flex flex-col group transform hover:-translate-y-1">
            <!-- Image -->
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 flex justify-center items-center h-56 border-b border-gray-100 relative overflow-hidden">
                @if($p->image)
                    <img src="{{ Str::startsWith($p->image, 'http') ? $p->image : asset('storage/' . $p->image) }}" alt="{{ $p->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                    <div class="absolute inset-0 bg-navy/0 group-hover:bg-navy/5 transition-colors duration-300"></div>
                    <svg class="h-16 w-16 text-gray-300 group-hover:text-navy transition-colors duration-300 transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                @endif
            </div>
            
            <!-- Details -->
            <div class="p-6 flex flex-col flex-grow">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-base font-bold text-gray-900 line-clamp-2 leading-tight group-hover:text-navy transition-colors">{{ $p->name }}</h3>
                </div>
                <p class="text-xs font-bold text-gold uppercase tracking-wider mb-4">{{ $p->category->name ?? 'Umum' }}</p>
                
                <div class="mt-auto">
                    <div class="flex items-center justify-between mb-5">
                        <span class="text-xl font-black text-gray-900">Rp{{ number_format($p->price, 0, ',', '.') }}</span>
                        <span class="text-xs font-semibold text-navy bg-slate-100 px-3 py-1 rounded-full border border-slate-200">Stok: {{ $p->stock }}</span>
                    </div>
                    
                    <!-- Action -->
                    <form action="/cart_items" method="POST">
                        @csrf
                        <input type="hidden" name="products_id" value="{{ $p->products_id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-gold hover:bg-gold-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gold transition-colors">
                            Tambah ke Keranjang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

@if($products->isEmpty())
    <div class="text-center py-20 bg-white rounded-2xl border border-gray-100 shadow-sm">
        <div class="mx-auto h-16 w-16 bg-slate-100 text-navy rounded-full flex items-center justify-center mb-4">
            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
        </div>
        <h3 class="mt-2 text-lg font-bold text-gray-900">Produk tidak ditemukan</h3>
        <p class="mt-1 text-sm text-gray-500">Mulai dengan menambahkan produk baru.</p>
    </div>
@endif

@endsection