@extends('layouts.app')
@section('title', 'Financeiro | DU.HYPE')
@section('content')
<section class="section">
    <div class="section-heading"><span class="eyebrow">Admin</span><h1>Financeiro</h1></div>
    <div class="stat-grid"><div class="stat"><span>Faturamento</span><strong>R$ {{ number_format($total, 2, ',', '.') }}</strong></div><div class="stat"><span>Ticket médio</span><strong>R$ {{ number_format($ticket, 2, ',', '.') }}</strong></div><div class="stat"><span>Itens vendidos</span><strong>{{ $itemsSold }}</strong></div></div>
    <div class="dashboard-grid">
        <div class="panel"><h2>Faturamento mensal</h2>@forelse($monthly as $m)<div class="summary-row"><span>{{ $m->mes }} · {{ $m->pedidos }} pedidos</span><strong>R$ {{ number_format($m->total, 2, ',', '.') }}</strong></div>@empty<p>Sem vendas.</p>@endforelse</div>
        <div class="panel"><h2>Produtos mais vendidos</h2>@forelse($topProducts as $item)<div class="summary-row"><span>{{ $item->product->nome ?? 'Produto' }} · {{ $item->quantidade_total }} un.</span><strong>R$ {{ number_format($item->faturamento, 2, ',', '.') }}</strong></div>@empty<p>Sem vendas.</p>@endforelse</div>
    </div>
    <h2>Pedidos</h2>
    <div class="table-wrap"><table><thead><tr><th>#</th><th>Cliente</th><th>Data</th><th>Status</th><th>Total</th></tr></thead><tbody>@foreach($orders as $order)<tr><td>{{ $order->id }}</td><td>{{ $order->user->nome ?? 'Cliente' }}</td><td>{{ $order->data_pedido->format('d/m/Y') }}</td><td>{{ $order->status_pagamento }}</td><td>R$ {{ number_format($order->valor_total, 2, ',', '.') }}</td></tr>@endforeach</tbody></table></div>
    {{ $orders->links() }}
</section>
@endsection
