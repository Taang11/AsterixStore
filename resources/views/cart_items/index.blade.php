@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Keranjang Belanja</h1>
        <p class="text-sm text-gray-500 mt-1">Periksa kembali barang belanjaan Anda sebelum checkout.</p>
    </div>

    @if($cart && $cart->items->count() > 0)
        @php $total_price = 0; @endphp

        <div class="bg-white shadow-lg shadow-navy/5 rounded-2xl border border-gray-100 overflow-hidden mb-8">
            <ul class="divide-y divide-gray-100">
                @foreach($cart->items as $item)
                    @php $total_price += ($item->product->price * $item->quantity); @endphp
                    <li class="p-6 flex flex-col sm:flex-row items-center sm:items-start gap-6 hover:bg-slate-50 transition-colors">
                        
                        <!-- Product Image -->
                        <div class="w-24 h-24 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl flex items-center justify-center flex-shrink-0 border border-gray-100 overflow-hidden">
                            @if($item->product->image)
                                <img src="{{ Str::startsWith($item->product->image, 'http') ? $item->product->image : asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                            @else
                                <svg class="h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            @endif
                        </div>
                        
                        <!-- Product Info -->
                        <div class="flex-1 text-center sm:text-left w-full sm:w-auto">
                            <h3 class="text-lg font-bold text-gray-900 line-clamp-1">{{ $item->product->name }}</h3>
                            <p class="mt-1 text-sm font-semibold text-navy">Rp{{ number_format($item->product->price, 0, ',', '.') }}</p>
                            
                            <div class="mt-4 flex items-center justify-center sm:justify-start space-x-4">
                                <form action="/cart_items/{{ $item->cart_items_id }}" method="POST" class="flex items-center border border-gray-200 rounded-lg shadow-sm bg-white overflow-hidden">
                                    @csrf
                                    @method('PUT')
                                    <button type="button" class="px-3 py-1.5 text-gray-500 hover:text-navy hover:bg-slate-50 border-r border-gray-200 transition-colors" onclick="this.nextElementSibling.stepDown(); this.form.submit()">-</button>
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" 
                                           class="w-12 py-1.5 text-center text-sm font-bold text-gray-900 focus:outline-none bg-transparent appearance-none" onchange="this.form.submit()">
                                    <button type="button" class="px-3 py-1.5 text-gray-500 hover:text-navy hover:bg-slate-50 border-l border-gray-200 transition-colors" onclick="this.previousElementSibling.stepUp(); this.form.submit()">+</button>
                                </form>

                                <form action="/cart_items/{{ $item->cart_items_id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-bold text-red-500 hover:text-red-700 transition-colors px-2 py-1 rounded-md hover:bg-red-50" onclick="return confirm('Hapus item ini dari keranjang?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Subtotal -->
                        <div class="mt-4 sm:mt-0 text-center sm:text-right">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Subtotal</p>
                            <p class="text-xl font-black text-gray-900">Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Checkout Summary -->
        <div class="bg-navy rounded-2xl p-6 sm:p-8 shadow-xl shadow-navy/20 relative overflow-hidden">
            <!-- Decorative circle -->
            <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white opacity-5"></div>
            
            <form action="{{ route('checkout') }}" method="POST" class="relative z-10">
                @csrf
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                    
                    <div class="w-full md:w-1/2">
                        <label class="block text-sm font-bold text-white mb-2">Alamat Pengiriman</label>
                        <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center">
                            @if($addresses->count() > 0)
                                <select name="addresses_id" required class="block w-full px-4 py-3 border border-transparent bg-white/10 rounded-xl focus:outline-none focus:ring-2 focus:ring-gold text-white sm:text-sm font-medium appearance-none">
                                    <option value="" class="text-gray-900">Pilih alamat</option>
                                    @foreach($addresses as $address)
                                        <option value="{{ $address->addresses_id }}" class="text-gray-900">{{ $address->city }}, {{ $address->district }}</option>
                                    @endforeach
                                </select>
                            @else
                                <select name="addresses_id" required disabled class="block w-full px-4 py-3 border border-transparent bg-white/5 rounded-xl text-gray-400 sm:text-sm font-medium">
                                    <option value="">Alamat tidak tersedia</option>
                                </select>
                            @endif
                            <a href="/addresses/create" class="inline-flex items-center px-5 py-3 border border-white/20 text-sm font-bold rounded-xl text-white bg-transparent hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-navy focus:ring-white whitespace-nowrap transition-colors">
                                Tambah Alamat
                            </a>
                        </div>
                    </div>
                    
                    <div class="w-full md:w-auto text-left md:text-right flex flex-col md:items-end gap-4 mt-6 md:mt-0 pt-6 md:pt-0 border-t border-white/10 md:border-0">
                        <div>
                            <p class="text-sm font-medium text-gray-300 mb-1">Total ({{ $cart->items->count() }} item)</p>
                            <p class="text-4xl font-black text-white">Rp{{ number_format($total_price, 0, ',', '.') }}</p>
                        </div>
                        
                        <button type="submit" {{ $addresses->count() == 0 ? 'disabled' : '' }} 
                                class="w-full md:w-auto px-10 py-4 shadow-lg text-sm font-bold rounded-xl text-white bg-gold hover:bg-gold-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-navy focus:ring-gold transition-all transform hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
                            Lanjut ke Pembayaran
                        </button>
                    </div>
                </div>
            </form>
        </div>

    @else
        <div class="text-center py-20 bg-white rounded-2xl border border-gray-100 shadow-sm">
            <div class="mx-auto h-16 w-16 bg-slate-100 text-navy rounded-full flex items-center justify-center mb-4">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Keranjang belanja kosong</h3>
            <p class="mt-1 text-sm text-gray-500 mb-6">Sepertinya Anda belum menambahkan produk apapun.</p>
            <a href="/products" class="inline-flex items-center px-6 py-3 border border-transparent shadow-sm text-sm font-bold rounded-xl text-white bg-navy hover:bg-navy-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-navy transition-all transform hover:-translate-y-0.5">
                Mulai Belanja
            </a>
        </div>
    @endif
</div>

<style>
/* Remove number input arrows */
input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
  -webkit-appearance: none; 
  margin: 0; 
}
input[type=number] {
  -moz-appearance: textfield;
}
</style>
@endsection