@extends('layouts.app')
@section('title', 'Novidades | DU.HYPE')
@section('content')
<section class="section">
    <div class="section-heading"><span class="eyebrow">Novidades</span><h1>Últimos produtos cadastrados</h1></div>
    <div class="product-grid">
        @foreach($products as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>
@endsection
