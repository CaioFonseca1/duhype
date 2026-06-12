<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockSize;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'produtos' => Product::count(),
            'usuarios' => User::count(),
            'pedidos' => Order::count(),
            'faturamento' => Order::where('status_pagamento', 'Aprovado')->sum('valor_total'),
            'estoque_baixo' => StockSize::where('quantidade', '<=', 3)->count(),
        ];

        $recentOrders = Order::with('user')->orderByDesc('data_pedido')->take(5)->get();
        $lowStock = StockSize::with('product')->where('quantidade', '<=', 3)->orderBy('quantidade')->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStock'));
    }
}
