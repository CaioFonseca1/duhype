<?php $__env->startSection('title', 'Checkout | DU.HYPE'); ?>
<?php $__env->startSection('content'); ?>
<section class="section narrow">
    <div class="section-heading"><span class="eyebrow">Pagamento</span><h1>Finalizar compra</h1></div>
    <div class="checkout-layout">
        <div class="panel">
            <h2>Resumo</h2>
            <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="summary-row"><span><?php echo e($item['nome']); ?> · <?php echo e($item['tamanho']); ?> x <?php echo e($item['quantidade']); ?></span><strong>R$ <?php echo e(number_format($item['preco'] * $item['quantidade'], 2, ',', '.')); ?></strong></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="summary-row total"><span>Total</span><strong>R$ <?php echo e(number_format($total, 2, ',', '.')); ?></strong></div>
        </div>
        <form class="panel form-grid" method="POST" action="<?php echo e(route('checkout.store')); ?>">
            <?php echo csrf_field(); ?>
            <h2>Pagamento simulado</h2>
            <label>Método
                <select name="metodo_pagamento" required>
                    <option>Pix</option><option>Cartão de crédito</option><option>Cartão de débito</option><option>Boleto</option>
                </select>
            </label>
            <p class="muted">Ao confirmar, o pedido é criado, o pagamento fica aprovado e o estoque é descontado.</p>
            <button class="btn btn-primary" type="submit">Confirmar pedido</button>
        </form>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\projeto\duhype_laravel\resources\views/checkout/show.blade.php ENDPATH**/ ?>