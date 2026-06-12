@extends('layouts.app')
@section('title', 'Produtos admin | DU.HYPE')
@section('content')
<section class="section">
    <div class="section-heading split">
        <div><span class="eyebrow">Admin</span><h1>Produtos</h1></div>
        <a class="btn btn-primary" href="{{ route('admin.products.create') }}">Novo produto</a>
    </div>
    <form class="filters" method="GET"><input type="search" name="busca" value="{{ request('busca') }}" placeholder="Buscar produto"><button class="btn btn-secondary">Buscar</button></form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Imagem</th><th>Produto</th><th>Marca</th><th>Categoria</th><th>Estoque</th><th>Preço mínimo</th><th>Ações</th></tr></thead>
            <tbody>
            @foreach($products as $product)
                <tr>
                    <td><img class="preview-thumb" src="{{ $product->imagem_url }}" alt="{{ $product->nome }}"></td>
                    <td>{{ $product->nome }}</td>
                    <td>{{ $product->marca }}</td>
                    <td>{{ $product->categoria }}</td>
                    <td>{{ $product->stockSizes->sum('quantidade') }}</td>
                    <td>{{ $product->preco_minimo ? 'R$ '.number_format($product->preco_minimo, 2, ',', '.') : '-' }}</td>
                    <td class="actions"><a href="{{ route('admin.products.edit', $product) }}">Editar</a><form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Remover produto?')">@csrf @method('DELETE')<button class="link-button danger">Excluir</button></form></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
</section>
@endsection
