<?php $__env->startSection('title', 'DU.HYPE | Início'); ?>

<?php $__env->startSection('content'); ?>
<div class="discount-strip">DESCONTO DE 20% NA PRIMEIRA COMPRA</div>

<section class="hero hero-fixed">
    <div class="hero-text-box">
        <span class="eyebrow">DU.HYPE ORIGINAL</span>

        <h1><?php echo e($heroProduct?->nome ?? 'Air Force 1'); ?></h1>

        <p>
            <?php echo e($heroProduct?->descricao ?? 'Durável e atemporal, com construção clássica dos anos 80 e estilo versátil.'); ?>

        </p>

        <div class="hero-actions">
            <?php if($heroProduct): ?>
                <a class="btn btn-primary" href="<?php echo e(route('products.show', $heroProduct)); ?>">
                    Comprar agora
                </a>
            <?php else: ?>
                <a class="btn btn-primary" href="#catalogo">
                    Comprar agora
                </a>
            <?php endif; ?>

            <a class="btn btn-secondary" href="#catalogo">
                Saber mais
            </a>
        </div>
    </div>

    <div class="hero-media hero-static-image">
        <span class="hero-badge">Novo drop</span>

        <?php if($heroProduct): ?>
            <a href="<?php echo e(route('products.show', $heroProduct)); ?>" class="hero-static-link">
                <img src="<?php echo e($heroProduct->imagem_url); ?>" alt="<?php echo e($heroProduct->nome); ?>">
            </a>
        <?php else: ?>
            <a href="#catalogo" class="hero-static-link">
                <img src="<?php echo e(asset('img/air-force.png')); ?>" alt="Air Force 1">
            </a>
        <?php endif; ?>
    </div>
</section>

<section class="brand-carousel-section">
    <button class="brand-arrow" type="button" onclick="changeBrandSlide(-1)">‹</button>

    <div class="brand-window">
        <?php $__currentLoopData = collect($brands)->values(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $words = explode(' ', trim($brand));
                $logo = count($words) > 1
                    ? strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1))
                    : strtoupper(substr($brand, 0, 4));
            ?>

            <a href="<?php echo e(route('home', ['marca' => $brand])); ?>"
               class="brand-item brand-slide <?php echo e($index < 4 ? 'active' : ''); ?>">
                <div class="brand-logo"><?php echo e($logo); ?></div>
                <span><?php echo e($brand); ?></span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
            <?php $__currentLoopData = $products->getCollection()->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('products.show', $product)); ?>"
                   class="hero-slide <?php echo e($index === 0 ? 'active' : ''); ?>"
                   data-name="<?php echo e($product->nome); ?>"
                   data-brand="<?php echo e($product->marca); ?>"
                   data-price="R$ <?php echo e(number_format($product->stockSizes->min('preco') ?? 0, 2, ',', '.')); ?>"
                   data-url="<?php echo e(route('products.show', $product)); ?>">
                    <img src="<?php echo e($product->imagem_url); ?>" alt="<?php echo e($product->nome); ?>">
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <button class="hero-arrow hero-arrow-right" type="button" onclick="changeHeroSlide(1)">
            ›
        </button>
    </div>

    <div class="shoe-carousel-info">
        <span class="eyebrow">Tênis em rotação</span>

        <h2 id="carouselProductName">
            <?php echo e($products->getCollection()->first()?->nome ?? 'Produto em destaque'); ?>

        </h2>

        <p id="carouselProductBrand">
            <?php echo e($products->getCollection()->first()?->marca ?? 'DU.HYPE'); ?>

        </p>

        <strong id="carouselProductPrice">
            R$ <?php echo e(number_format($products->getCollection()->first()?->stockSizes->min('preco') ?? 0, 2, ',', '.')); ?>

        </strong>

        <a id="carouselProductLink"
           class="btn btn-primary"
           href="<?php echo e($products->getCollection()->first() ? route('products.show', $products->getCollection()->first()) : '#catalogo'); ?>">
            Ver produto
        </a>
    </div>
</section>

<?php if($highlights->isNotEmpty()): ?>
<section class="section">
    <div class="section-heading">
        <span class="eyebrow">Mais Vistos</span>
        <h2>Destaques da loja</h2>
    </div>

    <div class="product-grid">
        <?php $__currentLoopData = $highlights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $product]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php endif; ?>

<section class="section" id="catalogo">
    <div class="section-heading split">
        <div>
            <span class="eyebrow">Todos</span>
            <h2>Catálogo</h2>
        </div>

        <form class="filters" method="GET" action="<?php echo e(route('home')); ?>">
            <input type="search" name="busca" value="<?php echo e(request('busca')); ?>" placeholder="Buscar tênis, marca...">

            <select name="marca">
                <option value="">Todas as marcas</option>
                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($brand); ?>" <?php if(request('marca') === $brand): echo 'selected'; endif; ?>>
                        <?php echo e($brand); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <select name="categoria">
                <option value="">Todas as categorias</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category); ?>" <?php if(request('categoria') === $category): echo 'selected'; endif; ?>>
                        <?php echo e(ucfirst($category)); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <button class="btn btn-primary" type="submit">
                Filtrar
            </button>
        </form>
    </div>

    <div class="product-grid">
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $product]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="empty-state">Nenhum produto encontrado.</p>
        <?php endif; ?>
    </div>

    <div class="pagination-area">
        <?php echo e($products->links()); ?>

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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\projeto\duhype_laravel\resources\views/home.blade.php ENDPATH**/ ?>