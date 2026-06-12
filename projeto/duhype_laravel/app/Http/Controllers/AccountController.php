<?php

namespace App\Http\Controllers;

use App\Models\Order;

class AccountController extends Controller
{
    public function orders()
    {
        $orders = Order::with('items.product')
            ->where('usuario_id', data_get(session('usuario'), 'id'))
            ->orderByDesc('data_pedido')
            ->paginate(10);

        return view('account.orders', compact('orders'));
    }
}
