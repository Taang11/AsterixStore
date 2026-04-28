@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Daftar Pesanan</h1>
        <p class="text-sm text-gray-500 mt-1">Lihat riwayat dan status pesanan Anda.</p>
    </div>

    @if($orders && $orders->count() > 0)
        <div class="space-y-6">
            @foreach($orders as $o)
                <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-xl hover:shadow-navy/5 transition-all duration-300 transform hover:-translate-y-1">
                    <!-- Order Header -->
                    <div class="bg-gradient-to-r from-slate-50 to-white px-6 py-4 flex flex-col md:flex-row md:justify-between md:items-center border-b border-slate-100">
                        <div class="flex flex-col mb-2 md:mb-0">
                            <span class="text-xs font-bold text-navy uppercase tracking-wider">ID Pesanan</span>
                            <span class="text-base font-black text-gray-900">#{{ $o->orders_id }}</span>
                        </div>
                        <div class="flex items-center space-x-6">
                            <div class="flex flex-col text-left md:text-right">
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tanggal</span>
                                <span class="text-sm font-semibold text-gray-700">{{ $o->created_at ? $o->created_at->format('d M Y, H:i') : '' }}</span>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold capitalize shadow-sm {{ $o->status == 'pending' ? 'bg-gold text-white' : 'bg-green-500 text-white' }}">
                                {{ $o->status }}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Order Body -->
                    <div class="px-6 py-6 flex flex-col md:flex-row justify-between items-start gap-6">
                        <div class="w-full md:w-2/3 space-y-4">
                            @foreach($o->items as $item)
                                <div class="flex items-center space-x-4">
                                    <div class="w-14 h-14 bg-gray-50 rounded-xl flex items-center justify-center flex-shrink-0 border border-gray-100 overflow-hidden">
                                        @if($item->product->image)
                                            <img src="{{ Str::startsWith($item->product->image, 'http') ? $item->product->image : asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-bold text-gray-900 truncate">{{ $item->product->name }}</h4>
                                        <p class="text-sm font-semibold text-navy mt-0.5">{{ $item->quantity }} &times; Rp{{ number_format($item->price, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="w-full md:w-1/3 pt-6 md:pt-0 border-t md:border-t-0 md:border-l border-gray-100 md:pl-6 flex flex-col justify-between h-full">
                            <div class="mb-4">
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Total Tagihan</p>
                                <p class="text-2xl font-black text-gray-900">Rp{{ number_format($o->total_price, 0, ',', '.') }}</p>
                            </div>
                            <a href="/orders/{{ $o->orders_id }}" class="inline-flex justify-center w-full md:w-auto px-5 py-2.5 border border-transparent shadow-sm text-sm font-bold rounded-xl text-white bg-navy hover:bg-navy-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-navy transition-colors">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-20 bg-white rounded-2xl border border-gray-100 shadow-sm">
            <div class="mx-auto h-16 w-16 bg-slate-100 text-navy rounded-full flex items-center justify-center mb-4">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Belum ada pesanan</h3>
            <p class="mt-1 text-sm text-gray-500 mb-6">Anda belum membuat pesanan apapun.</p>
            <a href="/products" class="inline-flex items-center px-6 py-3 border border-transparent shadow-sm text-sm font-bold rounded-xl text-white bg-navy hover:bg-navy-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-navy transition-all transform hover:-translate-y-0.5">
                Mulai Belanja
            </a>
        </div>
    @endif
</div>
@endsection