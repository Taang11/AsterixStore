@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Tambah Produk Baru</h1>
        <a href="/products" class="text-sm font-bold text-gray-500 hover:text-navy transition-colors">
            Batal
        </a>
    </div>

    <div class="bg-white shadow-lg shadow-navy/5 rounded-2xl border border-gray-100 overflow-hidden">
        <form action="/products" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
            @csrf
            
            <div>
                <label class="block text-sm font-bold text-navy mb-1.5">Nama Produk</label>
                <input type="text" name="name" required
                       class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-navy focus:border-navy focus:bg-white sm:text-sm text-gray-900 transition-all duration-300" placeholder="Masukkan nama produk">
            </div>

            <div>
                <label class="block text-sm font-bold text-navy mb-1.5">Gambar Produk (Opsional)</label>
                <input type="file" name="image" accept="image/*"
                       class="block w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-navy focus:border-navy focus:bg-white sm:text-sm text-gray-900 transition-all duration-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-navy/10 file:text-navy hover:file:bg-navy/20">
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-navy mb-1.5">Harga (Rp)</label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 font-medium sm:text-sm">Rp</span>
                        </div>
                        <input type="number" name="price" required
                               class="block w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-navy focus:border-navy focus:bg-white sm:text-sm text-gray-900 transition-all duration-300" placeholder="0">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-navy mb-1.5">Stok Tersedia</label>
                    <input type="number" name="stock" required
                           class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-navy focus:border-navy focus:bg-white sm:text-sm text-gray-900 transition-all duration-300" placeholder="0">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-navy mb-1.5">Kategori</label>
                <select name="categories_id" required
                        class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-navy focus:border-navy focus:bg-white sm:text-sm text-gray-900 transition-all duration-300">
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->categories_id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit" class="inline-flex justify-center py-3 px-8 border border-transparent shadow-sm text-sm font-bold rounded-xl text-white bg-navy hover:bg-navy-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-navy transition-all duration-300 transform hover:-translate-y-0.5">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>
@endsection