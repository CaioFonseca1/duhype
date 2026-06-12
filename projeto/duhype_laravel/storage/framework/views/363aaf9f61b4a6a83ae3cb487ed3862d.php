<a class="product-card" href="<?php echo e(route('products.show', $product)); ?>">
    <div class="product-image"><img src="<?php echo e($product->imagem_url); ?>" alt="<?php echo e($product->nome); ?>"></div>
    <div class="product-content">
        <span class="pill"><?php echo e($product->marca); ?></span>
        <h3><?php echo e($product->nome); ?></h3>
        <p><?php echo e(\Illuminate\Support\Str::limit($product->descricao, 88)); ?></p>
        <strong><?php echo e($product->preco_minimo ? 'R$ '.number_format($product->preco_minimo, 2, ',', '.') : 'Indisponível'); ?></strong>
    </div>
</a>
<?php /**PATH F:\projeto\duhype_laravel\resources\views/components/product-card.blade.php ENDPATH**/ ?>