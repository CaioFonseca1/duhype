@extends('layouts.app')
@section('title', 'Marcas | DU.HYPE')
@section('content')
<section class="section">
    <div class="section-heading"><span class="eyebrow">Marcas</span><h1>Produtos por marca</h1></div>
    @foreach($brands as $brand => $products)
        <h2 class="brand-title">{{ $brand }}</h2>
        <div class="product-grid compact">
            @foreach($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    @endforeach
</section>
@endsection
