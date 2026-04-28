<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Address;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = Address::where('user_id', 1)->get();
        return view('addresses.index', compact('addresses'));
    }

    public function create()
    {
        return view('addresses.create');
    }

    public function store(Request $request)
    {
        Address::create([
            'user_id' => 1,
            'province' => $request->province,
            'city' => $request->city,
            'district' => $request->district,
            'detail_address' => $request->detail_address
        ]);

        return redirect('/cart_items');
    }

    public function show($id)
    {
        $data = Address::findOrFail($id);
        return view('addresses.show', compact('data'));
    }

    public function edit($id)
    {
        $data = Address::findOrFail($id);
        return view('addresses.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Address::findOrFail($id);

        $data->update([
            'province' => $request->province,
            'city' => $request->city,
            'district' => $request->district,
            'detail_address' => $request->detail_address
        ]);

        return redirect('/cart_items');
    }

    public function destroy($id)
    {
        Address::findOrFail($id)->delete();
        return redirect('/addresses');
    }

    // API wilayah
    public function getProvinces()
    {
        $data = file_get_contents("https://emsifa.github.io/api-wilayah-indonesia/api/provinces.json");
        return response()->json(json_decode($data));
    }

    public function getCities($id)
    {
        $data = file_get_contents("https://emsifa.github.io/api-wilayah-indonesia/api/regencies/$id.json");
        return response()->json(json_decode($data));
    }

    public function getDistricts($id)
    {
        $data = file_get_contents("https://emsifa.github.io/api-wilayah-indonesia/api/districts/$id.json");
        return response()->json(json_decode($data));
    }

    public function getVillages($id)
    {
        $data = file_get_contents("https://emsifa.github.io/api-wilayah-indonesia/api/villages/$id.json");
        return response()->json(json_decode($data));
    }
}