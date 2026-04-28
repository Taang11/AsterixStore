@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Detail Pesanan</h1>
        <a href="/orders" class="text-sm font-bold text-gray-500 hover:text-navy transition-colors">
            &larr; Kembali ke Pesanan
        </a>
    </div>

    <div class="bg-white shadow-lg shadow-navy/5 rounded-2xl border border-gray-100 overflow-hidden mb-8">
        <div class="bg-gradient-to-r from-slate-50 to-white px-6 sm:px-8 py-5 flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-slate-100 gap-4">
            <div>
                <p class="text-sm font-bold text-navy uppercase tracking-wider">Pesanan #{{ $order->orders_id }}</p>
                <p class="text-xs font-semibold text-gray-500 mt-1">{{ $order->created_at ? $order->created_at->format('d M Y, H:i') : '' }}</p>
            </div>
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold capitalize shadow-sm {{ $order->status == 'pending' ? 'bg-gold text-white' : 'bg-green-500 text-white' }}">
                {{ $order->status }}
            </span>
        </div>

        <div class="p-6 sm:p-8 space-y-8">
            <!-- Items Section -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 mb-4">Ringkasan Belanjaan</h3>
                <div class="border border-gray-100 rounded-xl overflow-hidden shadow-sm">
                    <ul class="divide-y divide-gray-100">
                        @foreach($order->items as $item)
                            <li class="p-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                                <div class="flex items-center space-x-4">
                                    <div class="w-14 h-14 bg-gray-50 rounded-lg flex items-center justify-center flex-shrink-0 border border-gray-100 overflow-hidden">
                                        @if($item->product->image)
                                            <img src="{{ Str::startsWith($item->product->image, 'http') ? $item->product->image : asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-bold text-gray-900">{{ $item->product->name }}</h4>
                                        <p class="text-sm font-semibold text-gray-500">Jml: {{ $item->quantity }}</p>
                                    </div>
                                </div>
                                <div class="text-sm font-black text-navy">
                                    Rp{{ number_format($item->price, 0, ',', '.') }}
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Payment Information -->
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Info Pembayaran</h3>
                    <div class="bg-gray-50 p-5 rounded-xl border border-gray-100 shadow-sm">
                        @if($order->payment)
                            <dl class="space-y-4 text-sm">
                                <div class="flex justify-between border-b border-gray-200 pb-3">
                                    <dt class="font-semibold text-gray-500">Metode</dt>
                                    <dd class="font-bold text-navy uppercase">{{ $order->payment->method }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="font-semibold text-gray-500">Status</dt>
                                    <dd class="font-bold capitalize px-2 py-0.5 rounded-md {{ $order->payment->status == 'paid' ? 'bg-green-100 text-green-700' : 'bg-gold/20 text-gold-dark' }}">
                                        {{ $order->payment->status }}
                                    </dd>
                                </div>
                            </dl>
                        @else
                            <div class="text-center py-4">
                                <p class="text-sm font-medium text-gray-500 mb-4">Pembayaran diperlukan untuk memproses pesanan ini.</p>
                                
                                @if($snapToken)
                                    <button id="pay-button" class="w-full inline-flex justify-center items-center px-4 py-3 border border-transparent shadow-md text-sm font-bold rounded-xl text-white bg-gold hover:bg-gold-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gold transition-all transform hover:-translate-y-0.5">
                                        Bayar Sekarang
                                    </button>

                                    <!-- Hidden form to handle success postback -->
                                    <form id="payment-success-form" action="{{ route('pay', $order->orders_id) }}" method="POST" style="display:none;">
                                        @csrf
                                        <input type="hidden" name="result_data" id="result-data">
                                    </form>

                                    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="Mid-client-mCFGiui7tJ5oMGSk"></script>
                                    <script type="text/javascript">
                                        document.getElementById('pay-button').onclick = function(){
                                            snap.pay('{{ $snapToken }}', {
                                                onSuccess: function(result){
                                                    document.getElementById('result-data').value = JSON.stringify(result);
                                                    document.getElementById('payment-success-form').submit();
                                                },
                                                onPending: function(result){
                                                    alert("Menunggu pembayaran!");
                                                },
                                                onError: function(result){
                                                    alert("Pembayaran gagal!");
                                                },
                                                onClose: function(){
                                                    console.log('Anda menutup popup sebelum menyelesaikan pembayaran');
                                                }
                                            });
                                        };
                                    </script>
                                @else
                                    <p class="text-red-500 text-sm font-bold">Gagal mengambil token pembayaran. Silakan muat ulang halaman.</p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Total Amount -->
                <div class="flex flex-col justify-end">
                    <div class="bg-navy p-6 rounded-xl shadow-lg relative overflow-hidden">
                        <div class="absolute top-0 right-0 -mr-6 -mt-6 w-24 h-24 rounded-full bg-white opacity-5"></div>
                        <div class="relative flex justify-between items-center text-lg">
                            <span class="font-bold text-gray-300">Total</span>
                            <span class="text-3xl font-black text-white">Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection