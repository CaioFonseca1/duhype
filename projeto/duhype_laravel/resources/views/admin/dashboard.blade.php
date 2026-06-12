@extends('layouts.app')
@section('title', 'Admin | DU.HYPE')
@section('content')
<section class="section">
    <div class="section-heading split">
        <div><span class="eyebrow">Administração</span><h1>Dashboard</h1></div>
        <div class="admin-tabs">
            <a href="{{ route('admin.products.index') }}">Produtos</a>
            <a href="{{ route('admin.stock.index') }}">Estoque</a>
            <a href="{{ route('admin.finance.index') }}">Financeiro</a>
            <a href="{{ route('admin.orders.index') }}">Pedidos</a>
        </div>
    </div>
    <div class="stat-grid">
        <div class="stat"><span>Produtos</span><strong>{{ $stats['produtos'] }}</strong></div>
        <div class="stat"><span>Usuários</span><strong>{{ $stats['usuarios'] }}</strong></div>
        <div class="stat"><span>Pedidos</span><strong>{{ $stats['pedidos'] }}</strong></div>
        <div class="stat"><span>Faturamento</span><strong>R$ {{ number_format($stats['faturamento'], 2, ',', '.') }}</strong></div>
        <div class="stat alert-stat"><span>Estoque baixo</span><strong>{{ $stats['estoque_baixo'] }}</strong></div>
    </div>
    <div class="dashboard-grid">
        <div class="panel"><h2>Pedidos recentes</h2>@foreach($recentOrders as $order)<div class="summary-row"><span>#{{ $order->id }} · {{ $order->user->nome ?? 'Cliente' }}</span><strong>R$ {{ number_format($order->valor_total, 2, ',', '.') }}</strong></div>@endforeach</div>
        <div class="panel"><h2>Estoque crítico</h2>@foreach($lowStock as $stock)<div class="summary-row"><span>{{ $stock->product->nome ?? 'Produto' }} · {{ $stock->tamanho }}</span><strong>{{ $stock->quantidade }} un.</strong></div>@endforeach</div>
    </div>
</section>
@endsection
