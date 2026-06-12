@extends('layouts.app')
@section('title', 'Checkout | DU.HYPE')
@section('content')
<section class="section narrow">
    <div class="section-heading"><span class="eyebrow">Pagamento</span><h1>Finalizar compra</h1></div>
    <div class="checkout-layout">
        <div class="panel">
            <h2>Resumo</h2>
            @foreach($cart as $item)
                <div class="summary-row"><span>{{ $item['nome'] }} · {{ $item['tamanho'] }} x {{ $item['quantidade'] }}</span><strong>R$ {{ number_format($item['preco'] * $item['quantidade'], 2, ',', '.') }}</strong></div>
            @endforeach
            <div class="summary-row total"><span>Total</span><strong>R$ {{ number_format($total, 2, ',', '.') }}</strong></div>
        </div>
        <form class="panel form-grid" method="POST" action="{{ route('checkout.store') }}">
            @csrf
            <h2>Pagamento simulado</h2>
            <label>Método
                <select name="metodo_pagamento" required>
                    <option>Pix</option><option>Cartão de crédito</option><option>Cartão de débito</option><option>Boleto</option>
                </select>
            </label>
            <p class="muted">Ao confirmar, o pedido é criado, o pagamento fica aprovado e o estoque é descontado.</p>
            <button class="btn btn-primary" type="submit">Confirmar pedido</button>
        </form>
    </div>
</section>
@endsection
