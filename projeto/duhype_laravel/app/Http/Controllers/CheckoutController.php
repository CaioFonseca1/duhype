<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function show()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('warning', 'Adicione produtos ao carrinho antes de finalizar.');
        }

        $total = collect($cart)->sum(fn ($item) => $item['preco'] * $item['quantidade']);
        return view('checkout.show', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'metodo_pagamento' => ['required', 'in:Pix,Cartão de crédito,Cartão de débito,Boleto'],
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('warning', 'Seu carrinho está vazio.');
        }

        $order = DB::transaction(function () use ($cart, $data) {
            $total = 0;
            foreach ($cart as $item) {
                $stock = StockSize::whereKey($item['stock_id'])->lockForUpdate()->firstOrFail();
                if ($stock->quantidade < $item['quantidade']) {
                    throw new \RuntimeException('Estoque insuficiente para '.$item['nome'].' tamanho '.$item['tamanho']);
                }
                $total += $item['preco'] * $item['quantidade'];
            }

            $order = Order::create([
                'usuario_id' => data_get(session('usuario'), 'id'),
                'valor_total' => $total,
                'status_pagamento' => 'Aprovado',
                'metodo_pagamento' => $data['metodo_pagamento'],
                'data_pedido' => now(),
            ]);

            foreach ($cart as $item) {
                $stock = StockSize::whereKey($item['stock_id'])->lockForUpdate()->firstOrFail();
                $stock->decrement('quantidade', $item['quantidade']);

                OrderItem::create([
                    'pedido_id' => $order->id,
                    'produto_id' => $item['produto_id'],
                    'quantidade' => $item['quantidade'],
                    'tamanho' => $item['tamanho'],
                    'preco_unitario' => $item['preco'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');
        return redirect()->route('account.orders')->with('success', 'Pedido #'.$order->id.' criado com sucesso!');
    }
}
