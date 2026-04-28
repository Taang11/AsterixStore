<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Cart;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::with('items.product')
            ->where('user_id', auth()->id())
            ->first();

        $addresses = \App\Address::where('user_id', auth()->id())->get();

        return view('cart_items.index', compact('cart', 'addresses'));
    }

    public function create() {}

    public function store()
    {
        return Cart::firstOrCreate(['user_id' => auth()->id()]);
    }

    public function show($id)
    {
        $cart = Cart::with('items.product')->findOrFail($id);
        return view('cart_items.index', compact('cart'));
    }

    public function edit($id) {}

    public function update(Request $request, $id) {}

    public function destroy($id)
    {
        $cart = Cart::findOrFail($id);
        $cart->items()->delete();
        $cart->delete();

        return redirect('/cart-items');
    }
}