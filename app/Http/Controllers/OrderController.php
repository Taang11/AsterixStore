<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Order;
use App\OrderItem;
use App\Cart;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.product')->where('user_id', 1)->get();
        return view('orders.index', compact('orders'));
    }

    public function create() {}

    public function store(Request $request)
    {
        return $this->checkout($request);
    }

    public function show($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        $snapToken = null;

        if ($order->status == 'pending' && !$order->payment) {
            $serverKey = env('MIDTRANS_SERVER_KEY');
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => 'Basic ' . base64_encode($serverKey . ':')
            ])->post('https://app.sandbox.midtrans.com/snap/v1/transactions', [
                'transaction_details' => [
                    'order_id' => 'ORD-' . $order->orders_id . '-' . time(),
                    'gross_amount' => $order->total_price,
                ],
                'customer_details' => [
                    'first_name' => 'Pelanggan',
                    'email' => 'customer@asterix.com',
                ]
            ]);

            if ($response->successful()) {
                $snapToken = $response->json()['token'];
            }
        }

        return view('orders.show', compact('order', 'snapToken'));
    }

    public function edit($id) {}

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update($request->all());

        return redirect('/orders');
    }

    public function destroy($id)
    {
        Order::findOrFail($id)->delete();
        return redirect('/orders');
    }

    public function checkout(Request $request)
    {
        $cart = Cart::with('items.product')->where('user_id', 1)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect('/cart-items');
        }

        $total = 0;
        foreach ($cart->items as $item) {
            $total += $item->product->price * $item->quantity;
        }

        $order = Order::create([
            'user_id' => 1,
            'addresses_id' => $request->addresses_id,
            'total_price' => $total,
            'status' => 'pending'
        ]);

        foreach ($cart->items as $item) {
            OrderItem::create([
                'orders_id' => $order->orders_id,
                'products_id' => $item->products_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price
            ]);

            $item->product->decrement('stock', $item->quantity);
        }

        $cart->items()->delete();

        return redirect('/orders');
    }
}