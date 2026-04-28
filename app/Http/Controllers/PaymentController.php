<?php

namespace App\Http\Controllers;

use App\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::all();
        return view('payments.index', compact('payments'));
    }

    public function create() {}

    public function store() {}

    public function show($id)
    {
        $data = Payment::findOrFail($id);
        return view('payments.show', compact('data'));
    }

    public function edit($id) {}

    public function update() {}

    public function destroy($id)
    {
        Payment::findOrFail($id)->delete();
        return redirect('/payments');
    }

    public function pay(\Illuminate\Http\Request $request, $id)
    {
        $result = json_decode($request->result_data, true);
        $method = isset($result['payment_type']) ? $result['payment_type'] : 'midtrans';

        Payment::create([
            'orders_id' => $id,
            'method' => $method,
            'status' => 'paid'
        ]);

        \App\Order::where('orders_id', $id)->update(['status' => 'paid']);

        return redirect('/orders/'.$id)->with('success', 'Pembayaran berhasil!');
    }
}