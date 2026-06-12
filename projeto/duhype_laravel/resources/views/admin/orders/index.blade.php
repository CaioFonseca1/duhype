@extends('layouts.app')
@section('title', 'Pedidos admin | DU.HYPE')
@section('content')
<section class="section"><div class="section-heading"><span class="eyebrow">Admin</span><h1>Pedidos</h1></div><div class="table-wrap"><table><thead><tr><th>#</th><th>Cliente</th><th>Data</th><th>Status</th><th>Total</th><th></th></tr></thead><tbody>@foreach($orders as $order)<tr><td>{{ $order->id }}</td><td>{{ $order->user->nome ?? 'Cliente' }}</td><td>{{ $order->data_pedido->format('d/m/Y H:i') }}</td><td>{{ $order->status_pagamento }}</td><td>R$ {{ number_format($order->valor_total, 2, ',', '.') }}</td><td><a href="{{ route('admin.orders.show', $order) }}">Ver</a></td></tr>@endforeach</tbody></table></div>{{ $orders->links() }}</section>
@endsection
