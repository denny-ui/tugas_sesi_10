<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function checkout()
    {
        return view('checkout.index');
    }

    public function store(Request $request)
    {
        $order = Order::create($request->all());
        return redirect('/')->with('success', 'Pesanan berhasil dibuat.');
    }
}
