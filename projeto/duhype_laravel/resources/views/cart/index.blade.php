@extends('layouts.app')
@section('title', 'Carrinho | DU.HYPE')
@section('content')
<section class="section narrow">
    <div class="section-heading split">
        <div><span class="eyebrow">Compra</span><h1>Seu carrinho</h1></div>
        @if($cart)
            <form action="{{ route('cart.clear') }}" method="POST">@csrf @method('DELETE')<button class="link-button danger">Limpar carrinho</button></form>
        @endif
    </div>

    @if(empty($cart))
        <div class="empty-state">Seu carrinho está vazio. <a href="{{ route('home') }}">Ver produtos</a></div>
    @else
        <form action="{{ route('cart.update') }}" method="POST" class="cart-list">
            @csrf @method('PATCH')
            @foreach($cart as $stockId => $item)
                <div class="cart-item">
                    <img src="{{ $item['imagem'] }}" alt="{{ $item['nome'] }}">
                    <div>
                        <strong>{{ $item['nome'] }}</strong>
                        <span>{{ $item['marca'] }} · tamanho {{ $item['tamanho'] }}</span>
                        <span>R$ {{ number_format($item['preco'], 2, ',', '.') }}</span>
                    </div>
                    <input type="number" name="items[{{ $stockId }}]" min="1" value="{{ $item['quantidade'] }}">
                    <button class="btn btn-secondary" type="submit">Atualizar</button>
                </div>
            @endforeach
        </form>
        @foreach($cart as $stockId => $item)
            <form class="remove-form" action="{{ route('cart.remove', $stockId) }}" method="POST">
                @csrf @method('DELETE')
                <button class="link-button danger" type="submit">Remover {{ $item['nome'] }} tamanho {{ $item['tamanho'] }}</button>
            </form>
        @endforeach
        <div class="checkout-card">
            <span>Total</span>
            <strong>R$ {{ number_format($total, 2, ',', '.') }}</strong>
            <a class="btn btn-primary" href="{{ route('checkout.show') }}">Finalizar compra</a>
        </div>
    @endif
</section>
@endsection
