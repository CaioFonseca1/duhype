@extends('layouts.app')
@section('title', 'Meus pedidos | DU.HYPE')
@section('content')
<section class="section narrow">
    <div class="section-heading"><span class="eyebrow">Conta</span><h1>Meus pedidos</h1></div>
    @forelse($orders as $order)
        <article class="panel order-card">
            <div class="split"><strong>Pedido #{{ $order->id }}</strong><span>{{ $order->data_pedido->format('d/m/Y H:i') }}</span></div>
            <div class="split"><span>{{ $order->status_pagamento }} · {{ $order->metodo_pagamento }}</span><strong>R$ {{ number_format($order->valor_total, 2, ',', '.') }}</strong></div>
            <ul>
                @foreach($order->items as $item)
                    <li>{{ $item->quantidade }}x {{ $item->product->nome ?? 'Produto removido' }} · tamanho {{ $item->tamanho }}</li>
                @endforeach
            </ul>
        </article>
    @empty
        <div class="empty-state">Você ainda não fez pedidos.</div>
    @endforelse
    {{ $orders->links() }}
</section>
@endsection
