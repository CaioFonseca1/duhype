<?php

namespace App\Http\Controllers;

use App\Models\Product;

class PageController extends Controller
{
    public function brands()
    {
        $brands = Product::with('stockSizes')->get()->groupBy('marca');
        return view('pages.brands', compact('brands'));
    }

    public function news()
    {
        $products = Product::with('stockSizes')->latest()->take(6)->get();
        return view('pages.news', compact('products'));
    }

    public function feed()
    {
        return view('pages.feed');
    }

    public function libras()
    {
        return view('pages.libras');
    }
}
