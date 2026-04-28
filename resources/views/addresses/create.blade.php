@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Tambah Alamat Pengiriman</h1>
        <a href="/cart_items" class="text-sm font-bold text-gray-500 hover:text-navy transition-colors">
            Batal
        </a>
    </div>

    <div class="bg-white shadow-lg shadow-navy/5 rounded-2xl border border-gray-100 overflow-hidden">
        <form action="/addresses" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-navy mb-1.5">Provinsi</label>
                    <select id="province" class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-navy focus:border-navy focus:bg-white sm:text-sm text-gray-900 transition-all duration-300" required></select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-navy mb-1.5">Kota/Kabupaten</label>
                    <select id="city" class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-navy focus:border-navy focus:bg-white sm:text-sm text-gray-900 transition-all duration-300" required>
                        <option value="">Pilih Provinsi Dulu</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-navy mb-1.5">Kecamatan</label>
                    <select id="district" class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-navy focus:border-navy focus:bg-white sm:text-sm text-gray-900 transition-all duration-300" required>
                        <option value="">Pilih Kota Dulu</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-navy mb-1.5">Desa/Kelurahan</label>
                    <select id="village" class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-navy focus:border-navy focus:bg-white sm:text-sm text-gray-900 transition-all duration-300" required>
                        <option value="">Pilih Kecamatan Dulu</option>
                    </select>
                </div>
            </div>

            <input type="hidden" name="province">
            <input type="hidden" name="city">
            <input type="hidden" name="district">

            <div>
                <label class="block text-sm font-bold text-navy mb-1.5">Alamat Lengkap</label>
                <textarea name="detail_address" rows="3" placeholder="Nama jalan, gedung, nomor rumah..." required
                          class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-navy focus:border-navy focus:bg-white sm:text-sm text-gray-900 transition-all duration-300"></textarea>
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit" class="inline-flex justify-center py-3 px-8 border border-transparent shadow-sm text-sm font-bold rounded-xl text-white bg-navy hover:bg-navy-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-navy transition-all duration-300 transform hover:-translate-y-0.5">
                    Simpan Alamat
                </button>
            </div>
        </form>
    </div>
</div>

<script>
fetch('/api/provinces')
.then(res => res.json())
.then(data => {
    let select = document.getElementById('province');
    select.innerHTML = '<option value="">-- Pilih --</option>';
    data.forEach(p => select.innerHTML += `<option value="${p.id}">${p.name}</option>`);
});

document.getElementById('province').addEventListener('change', function(){
    fetch('/api/cities/' + this.value)
    .then(res => res.json())
    .then(data => {
        let city = document.getElementById('city');
        city.innerHTML = '<option value="">-- Pilih --</option>';
        data.forEach(c => city.innerHTML += `<option value="${c.id}">${c.name}</option>`);
    });
});

document.getElementById('city').addEventListener('change', function(){
    fetch('/api/districts/' + this.value)
    .then(res => res.json())
    .then(data => {
        let district = document.getElementById('district');
        district.innerHTML = '<option value="">-- Pilih --</option>';
        data.forEach(d => district.innerHTML += `<option value="${d.id}">${d.name}</option>`);
    });
});

document.getElementById('district').addEventListener('change', function(){
    fetch('/api/villages/' + this.value)
    .then(res => res.json())
    .then(data => {
        let village = document.getElementById('village');
        village.innerHTML = '<option value="">-- Pilih --</option>';
        data.forEach(v => village.innerHTML += `<option value="${v.id}">${v.name}</option>`);
    });
});

document.getElementById('village').addEventListener('change', function(){
    let province = document.getElementById('province');
    let city = document.getElementById('city');
    let district = document.getElementById('district');

    document.querySelector('input[name=province]').value = province.options[province.selectedIndex].text;
    document.querySelector('input[name=city]').value = city.options[city.selectedIndex].text;
    document.querySelector('input[name=district]').value = district.options[district.selectedIndex].text;
});
</script>
@endsection