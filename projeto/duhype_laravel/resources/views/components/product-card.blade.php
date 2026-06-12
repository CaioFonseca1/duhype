<a class="product-card" href="{{ route('products.show', $product) }}">
    <div class="product-image"><img src="{{ $product->imagem_url }}" alt="{{ $product->nome }}"></div>
    <div class="product-content">
        <span class="pill">{{ $product->marca }}</span>
        <h3>{{ $product->nome }}</h3>
        <p>{{ \Illuminate\Support\Str::limit($product->descricao, 88) }}</p>
        <strong>{{ $product->preco_minimo ? 'R$ '.number_format($product->preco_minimo, 2, ',', '.') : 'Indisponível' }}</strong>
    </div>
</a>
