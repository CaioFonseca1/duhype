@extends('layouts.app')

@section('title', 'DU.HYPE | Início')

@section('content')
<div class="discount-strip">DESCONTO DE 20% NA PRIMEIRA COMPRA</div>

<section class="hero hero-fixed">
    <div class="hero-text-box">
        <span class="eyebrow">DU.HYPE ORIGINAL</span>

        <h1>{{ $heroProduct?->nome ?? 'Air Force 1' }}</h1>

        <p>
            {{ $heroProduct?->descricao ?? 'Durável e atemporal, com construção clássica dos anos 80 e estilo versátil.' }}
        </p>

        <div class="hero-actions">
            @if($heroProduct)
                <a class="btn btn-primary" href="{{ route('products.show', $heroProduct) }}">
                    Comprar agora
                </a>
            @else
                <a class="btn btn-primary" href="#catalogo">
                    Comprar agora
                </a>
            @endif

            <a class="btn btn-secondary" href="#catalogo">
                Saber mais
            </a>
        </div>
    </div>

    <div class="hero-media hero-static-image">
        <span class="hero-badge">Novo drop</span>

        @if($heroProduct)
            <a href="{{ route('products.show', $heroProduct) }}" class="hero-static-link">
                <img src="{{ $heroProduct->imagem_url }}" alt="{{ $heroProduct->nome }}">
            </a>
        @else
            <a href="#catalogo" class="hero-static-link">
                <img src="{{ asset('img/air-force.png') }}" alt="Air Force 1">
            </a>
        @endif
    </div>
</section>

<section class="brand-carousel-section">
    <button class="brand-arrow" type="button" onclick="changeBrandSlide(-1)">‹</button>

    <div class="brand-window">
        @foreach(collect($brands)->values() as $index => $brand)
            @php
                $words = explode(' ', trim($brand));
                $logo = count($words) > 1
                    ? strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1))
                    : strtoupper(substr($brand, 0, 4));
            @endphp

            <a href="{{ route('home', ['marca' => $brand]) }}"
               class="brand-item brand-slide {{ $index < 4 ? 'active' : '' }}">
                <div class="brand-logo">{{ $logo }}</div>
                <span>{{ $brand }}</span>
            </a>
        @endforeach
    </div>

    <button class="brand-arrow" type="button" onclick="changeBrandSlide(1)">›</button>
</section>

<section class="shoe-carousel-section">
    <div class="hero-media hero-carousel">
        <span class="hero-badge">Em destaque</span>

        <button class="hero-arrow hero-arrow-left" type="button" onclick="changeHeroSlide(-1)">
            ‹
        </button>

        <div class="hero-slides">
            @foreach($products->getCollection()->take(5) as $index => $product)
                <a href="{{ route('products.show', $product) }}"
                   class="hero-slide {{ $index === 0 ? 'active' : '' }}"
                   data-name="{{ $product->nome }}"
                   data-brand="{{ $product->marca }}"
                   data-price="R$ {{ number_format($product->stockSizes->min('preco') ?? 0, 2, ',', '.') }}"
                   data-url="{{ route('products.show', $product) }}">
                    <img src="{{ $product->imagem_url }}" alt="{{ $product->nome }}">
                </a>
            @endforeach
        </div>

        <button class="hero-arrow hero-arrow-right" type="button" onclick="changeHeroSlide(1)">
            ›
        </button>
    </div>

    <div class="shoe-carousel-info">
        <span class="eyebrow">Tênis em rotação</span>

        <h2 id="carouselProductName">
            {{ $products->getCollection()->first()?->nome ?? 'Produto em destaque' }}
        </h2>

        <p id="carouselProductBrand">
            {{ $products->getCollection()->first()?->marca ?? 'DU.HYPE' }}
        </p>

        <strong id="carouselProductPrice">
            R$ {{ number_format($products->getCollection()->first()?->stockSizes->min('preco') ?? 0, 2, ',', '.') }}
        </strong>

        <a id="carouselProductLink"
           class="btn btn-primary"
           href="{{ $products->getCollection()->first() ? route('products.show', $products->getCollection()->first()) : '#catalogo' }}">
            Ver produto
        </a>
    </div>
</section>

@if($highlights->isNotEmpty())
<section class="section">
    <div class="section-heading">
        <span class="eyebrow">Mais Vistos</span>
        <h2>Destaques da loja</h2>
    </div>

    <div class="product-grid">
        @foreach($highlights as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>
@endif

<section class="section" id="catalogo">
    <div class="section-heading split">
        <div>
            <span class="eyebrow">Todos</span>
            <h2>Catálogo</h2>
        </div>

        <form class="filters" method="GET" action="{{ route('home') }}">
            <input type="search" name="busca" value="{{ request('busca') }}" placeholder="Buscar tênis, marca...">

            <select name="marca">
                <option value="">Todas as marcas</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand }}" @selected(request('marca') === $brand)>
                        {{ $brand }}
                    </option>
                @endforeach
            </select>

            <select name="categoria">
                <option value="">Todas as categorias</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" @selected(request('categoria') === $category)>
                        {{ ucfirst($category) }}
                    </option>
                @endforeach
            </select>

            <button class="btn btn-primary" type="submit">
                Filtrar
            </button>
        </form>
    </div>

    <div class="product-grid">
        @forelse($products as $product)
            <x-product-card :product="$product" />
        @empty
            <p class="empty-state">Nenhum produto encontrado.</p>
        @endforelse
    </div>

    <div class="pagination-area">
        {{ $products->links() }}
    </div>
</section>

<script>
    let heroCurrentSlide = 0;
    let brandStartIndex = 0;

    function updateCarouselInfo(slide) {
        const name = document.getElementById('carouselProductName');
        const brand = document.getElementById('carouselProductBrand');
        const price = document.getElementById('carouselProductPrice');
        const link = document.getElementById('carouselProductLink');

        if (!slide || !name || !brand || !price || !link) {
            return;
        }

        name.textContent = slide.dataset.name;
        brand.textContent = slide.dataset.brand;
        price.textContent = slide.dataset.price;
        link.href = slide.dataset.url;
    }

    function showHeroSlide(index) {
        const slides = document.querySelectorAll('.hero-slide');

        if (!slides.length) {
            return;
        }

        if (slides[heroCurrentSlide]) {
            slides[heroCurrentSlide].classList.remove('active');
        }

        heroCurrentSlide = index;

        if (heroCurrentSlide < 0) {
            heroCurrentSlide = slides.length - 1;
        }

        if (heroCurrentSlide >= slides.length) {
            heroCurrentSlide = 0;
        }

        slides[heroCurrentSlide].classList.add('active');
        updateCarouselInfo(slides[heroCurrentSlide]);
    }

    function changeHeroSlide(direction) {
        showHeroSlide(heroCurrentSlide + direction);
    }

    function updateBrandCarousel() {
        const brands = document.querySelectorAll('.brand-slide');

        if (!brands.length) {
            return;
        }

        brands.forEach(function (brand) {
            brand.classList.remove('active');
        });

        for (let i = 0; i < 4; i++) {
            const index = (brandStartIndex + i) % brands.length;
            brands[index].classList.add('active');
        }
    }

    function changeBrandSlide(direction) {
        const brands = document.querySelectorAll('.brand-slide');

        if (!brands.length) {
            return;
        }

        brandStartIndex += direction;

        if (brandStartIndex < 0) {
            brandStartIndex = brands.length - 1;
        }

        if (brandStartIndex >= brands.length) {
            brandStartIndex = 0;
        }

        updateBrandCarousel();
    }

    setInterval(function () {
        changeHeroSlide(1);
    }, 8000);

    setInterval(function () {
        changeBrandSlide(1);
    }, 5000);

    updateBrandCarousel();
</script>
@endsection
