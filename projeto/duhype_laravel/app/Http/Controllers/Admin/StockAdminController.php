<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockSize;
use Illuminate\Http\Request;

class StockAdminController extends Controller
{
    public function index()
    {
        $stocks = StockSize::with('product')->orderBy('quantidade')->paginate(20);
        return view('admin.stock', compact('stocks'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'stocks' => ['required', 'array'],
            'stocks.*.quantidade' => ['required', 'integer', 'min:0'],
            'stocks.*.preco' => ['required', 'numeric', 'min:0'],
        ]);

        foreach ($data['stocks'] as $id => $row) {
            StockSize::whereKey($id)->update([
                'quantidade' => (int) $row['quantidade'],
                'preco' => (float) $row['preco'],
            ]);
        }

        return back()->with('success', 'Estoque atualizado.');
    }
}
