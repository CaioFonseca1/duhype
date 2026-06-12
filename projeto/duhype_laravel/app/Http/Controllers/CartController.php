<?php

namespace App\Http\Controllers;

use App\Models\StockSize;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn ($item) => $item['preco'] * $item['quantidade']);
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'stock_id' => ['required', 'exists:estoque_tamanhos,id'],
            'quantidade' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $stock = StockSize::with('product')->findOrFail($data['stock_id']);
        if ($stock->quantidade <= 0) {
            return back()->with('error', 'Este tamanho está sem estoque.');
        }

        $cart = session('cart', []);
        $key = (string) $stock->id;
        $newQuantity = ($cart[$key]['quantidade'] ?? 0) + (int) $data['quantidade'];

        if ($newQuantity > $stock->quantidade) {
            return back()->with('error', 'Quantidade maior que o estoque disponível.');
        }

        $cart[$key] = [
            'stock_id' => $stock->id,
            'produto_id' => $stock->product->id,
            'nome' => $stock->product->nome,
            'marca' => $stock->product->marca,
            'tamanho' => $stock->tamanho,
            'quantidade' => $newQuantity,
            'preco' => (float) $stock->preco,
            'imagem' => $stock->product->imagem_url,
        ];

        session(['cart' => $cart]);
        return redirect()->route('cart.index')->with('success', 'Produto adicionado ao carrinho.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*' => ['integer', 'min:1', 'max:20'],
        ]);

        $cart = session('cart', []);
        foreach ($data['items'] as $stockId => $quantity) {
            if (!isset($cart[$stockId])) {
                continue;
            }
            $stock = StockSize::find($stockId);
            if (!$stock || $quantity > $stock->quantidade) {
                return back()->with('error', 'Um item ultrapassou o estoque disponível.');
            }
            $cart[$stockId]['quantidade'] = (int) $quantity;
        }

        session(['cart' => $cart]);
        return back()->with('success', 'Carrinho atualizado.');
    }

    public function remove(string $stockId)
    {
        $cart = session('cart', []);
        unset($cart[$stockId]);
        session(['cart' => $cart]);
        return back()->with('success', 'Item removido do carrinho.');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Carrinho limpo.');
    }
}
