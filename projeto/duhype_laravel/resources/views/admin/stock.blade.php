@extends('layouts.app')
@section('title', 'Estoque | DU.HYPE')
@section('content')
<section class="section">
    <div class="section-heading"><span class="eyebrow">Admin</span><h1>Estoque</h1></div>
    <form method="POST" action="{{ route('admin.stock.update') }}">@csrf @method('PATCH')
    <div class="table-wrap"><table><thead><tr><th>Produto</th><th>Tamanho</th><th>Quantidade</th><th>Preço</th></tr></thead><tbody>
        @foreach($stocks as $stock)
            <tr><td>{{ $stock->product->nome ?? '-' }}</td><td>{{ $stock->tamanho }}</td><td><input type="number" min="0" name="stocks[{{ $stock->id }}][quantidade]" value="{{ $stock->quantidade }}"></td><td><input type="number" min="0" step="0.01" name="stocks[{{ $stock->id }}][preco]" value="{{ $stock->preco }}"></td></tr>
        @endforeach
    </tbody></table></div>
    <button class="btn btn-primary" type="submit">Salvar estoque</button>
    </form>
    {{ $stocks->links() }}
</section>
@endsection
