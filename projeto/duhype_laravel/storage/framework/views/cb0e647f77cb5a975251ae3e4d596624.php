<?php $__env->startSection('title', 'Carrinho | DU.HYPE'); ?>
<?php $__env->startSection('content'); ?>
<section class="section narrow">
    <div class="section-heading split">
        <div><span class="eyebrow">Compra</span><h1>Seu carrinho</h1></div>
        <?php if($cart): ?>
            <form action="<?php echo e(route('cart.clear')); ?>" method="POST"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="link-button danger">Limpar carrinho</button></form>
        <?php endif; ?>
    </div>

    <?php if(empty($cart)): ?>
        <div class="empty-state">Seu carrinho está vazio. <a href="<?php echo e(route('home')); ?>">Ver produtos</a></div>
    <?php else: ?>
        <form action="<?php echo e(route('cart.update')); ?>" method="POST" class="cart-list">
            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stockId => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="cart-item">
                    <img src="<?php echo e($item['imagem']); ?>" alt="<?php echo e($item['nome']); ?>">
                    <div>
                        <strong><?php echo e($item['nome']); ?></strong>
                        <span><?php echo e($item['marca']); ?> · tamanho <?php echo e($item['tamanho']); ?></span>
                        <span>R$ <?php echo e(number_format($item['preco'], 2, ',', '.')); ?></span>
                    </div>
                    <input type="number" name="items[<?php echo e($stockId); ?>]" min="1" value="<?php echo e($item['quantidade']); ?>">
                    <button class="btn btn-secondary" type="submit">Atualizar</button>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </form>
        <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stockId => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <form class="remove-form" action="<?php echo e(route('cart.remove', $stockId)); ?>" method="POST">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="link-button danger" type="submit">Remover <?php echo e($item['nome']); ?> tamanho <?php echo e($item['tamanho']); ?></button>
            </form>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="checkout-card">
            <span>Total</span>
            <strong>R$ <?php echo e(number_format($total, 2, ',', '.')); ?></strong>
            <a class="btn btn-primary" href="<?php echo e(route('checkout.show')); ?>">Finalizar compra</a>
        </div>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\projeto\duhype_laravel\resources\views/cart/index.blade.php ENDPATH**/ ?>