<?php $__env->startSection('title', 'Meus pedidos | DU.HYPE'); ?>
<?php $__env->startSection('content'); ?>
<section class="section narrow">
    <div class="section-heading"><span class="eyebrow">Conta</span><h1>Meus pedidos</h1></div>
    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <article class="panel order-card">
            <div class="split"><strong>Pedido #<?php echo e($order->id); ?></strong><span><?php echo e($order->data_pedido->format('d/m/Y H:i')); ?></span></div>
            <div class="split"><span><?php echo e($order->status_pagamento); ?> · <?php echo e($order->metodo_pagamento); ?></span><strong>R$ <?php echo e(number_format($order->valor_total, 2, ',', '.')); ?></strong></div>
            <ul>
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($item->quantidade); ?>x <?php echo e($item->product->nome ?? 'Produto removido'); ?> · tamanho <?php echo e($item->tamanho); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty-state">Você ainda não fez pedidos.</div>
    <?php endif; ?>
    <?php echo e($orders->links()); ?>

</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\projeto\duhype_laravel\resources\views/account/orders.blade.php ENDPATH**/ ?>