<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\CartItem;
use App\Cart;

class CartItemController extends Controller
{
    public function index()
    {
        $cart = Cart::with('items.product')
            ->where('user_id', 1)
            ->first();

        $addresses = \App\Address::where('user_id', 1)->get();

        return view('cart_items.index', compact('cart', 'addresses'));
    }

    public function create()
    {
        return view('cart_items.create');
    }

    public function store(Request $request)
    {
        $cart = Cart::firstOrCreate(['user_id' => 1]);

        $item = CartItem::where('carts_id', $cart->carts_id)
            ->where('products_id', $request->products_id)
            ->first();

        if ($item) {
            $item->increment('quantity', $request->quantity);
        } else {
            CartItem::create([
                'carts_id' => $cart->carts_id,
                'products_id' => $request->products_id,
                'quantity' => $request->quantity
            ]);
        }

        return redirect('/cart_items');
    }

    public function show($id)
    {
        $item = CartItem::with('product')->findOrFail($id);
        return view('cart_items.edit', compact('item'));
    }

    public function edit($id)
    {
        $item = CartItem::findOrFail($id);
        return view('cart_items.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = CartItem::findOrFail($id);

        if ($request->quantity <= 0) {
            $item->delete();
        } else {
            $item->update(['quantity' => $request->quantity]);
        }

        return redirect('/cart_items');
    }

    public function destroy($id)
    {
        CartItem::findOrFail($id)->delete();
        return redirect('/cart_items');
    }
}