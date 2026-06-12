<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function show(Product $produto)
    {
        $produto->load('stockSizes');

        $related = Product::with('stockSizes')
            ->where('id', '!=', $produto->id)
            ->where(function ($query) use ($produto) {
                $query->where('marca', $produto->marca)
                    ->orWhere('categoria', $produto->categoria);
            })
            ->take(6)
            ->get();

        if ($related->count() < 6) {
            $extra = Product::with('stockSizes')
                ->where('id', '!=', $produto->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->take(6 - $related->count())
                ->get();

            $related = $related->merge($extra);
        }

        return view('products.show', compact('produto', 'related'));
    }
}