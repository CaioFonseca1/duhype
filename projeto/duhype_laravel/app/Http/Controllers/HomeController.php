<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('stockSizes');

        if ($request->filled('busca')) {
            $term = trim($request->busca);
            $query->where(function ($q) use ($term) {
                $q->where('nome', 'like', "%{$term}%")
                    ->orWhere('marca', 'like', "%{$term}%")
                    ->orWhere('categoria', 'like', "%{$term}%");
            });
        }

        if ($request->filled('marca')) {
            $query->where('marca', $request->marca);
        }

        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        $products = $query->orderByDesc('destaque')->orderBy('nome')->paginate(9)->withQueryString();
        $highlights = Product::with('stockSizes')->where('destaque', true)->take(3)->get();
        $heroProduct = Product::with('stockSizes')->where('nome', 'like', '%Air Force%')->first()
            ?? Product::with('stockSizes')->where('destaque', true)->first()
            ?? Product::with('stockSizes')->first();
        $brands = Product::query()->select('marca')->distinct()->orderBy('marca')->pluck('marca')->filter();
        $categories = Product::query()->select('categoria')->distinct()->orderBy('categoria')->pluck('categoria')->filter();

        return view('home', compact('products', 'highlights', 'heroProduct', 'brands', 'categories'));
    }
}
