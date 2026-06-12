@extends('layouts.app')

@section('title', $produto->nome.' | DU.HYPE')

@section('content')
<section class="product-detail">
    <div class="detail-image">
        <img src="{{ $produto->imagem_url }}" alt="{{ $produto->nome }}">
    </div>

    <div class="detail-info">
        <span class="pill">{{ $produto->marca }} · {{ ucfirst($produto->categoria) }}</span>

        <h1>{{ $produto->nome }}</h1>

        <p>{{ $produto->descricao }}</p>

        @if(session('usuario'))
            <form action="{{ route('cart.add') }}" method="POST" class="buy-box">
                @csrf

                <label for="stock_id">Escolha o tamanho</label>
                <select name="stock_id" id="stock_id" required>
                    @foreach($produto->stockSizes as $stock)
                        <option value="{{ $stock->id }}" @disabled($stock->quantidade <= 0)>
                            {{ $stock->tamanho }} · R$ {{ number_format($stock->preco, 2, ',', '.') }} · {{ $stock->quantidade }} un.
                        </option>
                    @endforeach
                </select>

                <label for="quantidade">Quantidade</label>
                <input type="number" id="quantidade" name="quantidade" min="1" value="1" required>

                <button class="btn btn-primary" type="submit">
                    Adicionar ao carrinho
                </button>
            </form>
        @else
            <div class="buy-box">
                <a class="btn btn-primary" href="{{ route('login', ['redirect' => url()->current()]) }}">
                    Faça login para continuar
                </a>

                <a class="btn btn-secondary" href="{{ route('register') }}">
                    Criar cadastro
                </a>
            </div>
        @endif
    </div>
</section>

@if($related->isNotEmpty())
<section class="section">
    <div class="section-heading">
        <span class="eyebrow">Relacionados</span>
        <h2>Você também pode gostar</h2>
    </div>

    <div class="product-grid">
        @foreach($related as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>
@endif
@endsection
