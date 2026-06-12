<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->orderByDesc('data_pedido')->paginate(12);
        $total = Order::where('status_pagamento', 'Aprovado')->sum('valor_total');
        $ticket = Order::where('status_pagamento', 'Aprovado')->avg('valor_total') ?? 0;
        $itemsSold = OrderItem::sum('quantidade');

        $monthly = Order::where('status_pagamento', 'Aprovado')
            ->orderBy('data_pedido')
            ->get()
            ->groupBy(fn ($order) => $order->data_pedido->format('Y-m'))
            ->map(fn ($orders, $mes) => (object) [
                'mes' => $mes,
                'total' => $orders->sum('valor_total'),
                'pedidos' => $orders->count(),
            ])
            ->values();

        $topProducts = OrderItem::query()
            ->select('produto_id', DB::raw('SUM(quantidade) as quantidade_total'), DB::raw('SUM(quantidade * preco_unitario) as faturamento'))
            ->with('product')
            ->groupBy('produto_id')
            ->orderByDesc('quantidade_total')
            ->take(5)
            ->get();

        return view('admin.finance', compact('orders', 'total', 'ticket', 'itemsSold', 'monthly', 'topProducts'));
    }
}
