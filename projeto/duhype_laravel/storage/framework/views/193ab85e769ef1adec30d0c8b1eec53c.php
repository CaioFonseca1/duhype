<?php $__env->startSection('title', 'Financeiro | DU.HYPE'); ?>
<?php $__env->startSection('content'); ?>
<section class="section">
    <div class="section-heading"><span class="eyebrow">Admin</span><h1>Financeiro</h1></div>
    <div class="stat-grid"><div class="stat"><span>Faturamento</span><strong>R$ <?php echo e(number_format($total, 2, ',', '.')); ?></strong></div><div class="stat"><span>Ticket médio</span><strong>R$ <?php echo e(number_format($ticket, 2, ',', '.')); ?></strong></div><div class="stat"><span>Itens vendidos</span><strong><?php echo e($itemsSold); ?></strong></div></div>
    <div class="dashboard-grid">
        <div class="panel"><h2>Faturamento mensal</h2><?php $__empty_1 = true; $__currentLoopData = $monthly; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="summary-row"><span><?php echo e($m->mes); ?> · <?php echo e($m->pedidos); ?> pedidos</span><strong>R$ <?php echo e(number_format($m->total, 2, ',', '.')); ?></strong></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p>Sem vendas.</p><?php endif; ?></div>
        <div class="panel"><h2>Produtos mais vendidos</h2><?php $__empty_1 = true; $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="summary-row"><span><?php echo e($item->product->nome ?? 'Produto'); ?> · <?php echo e($item->quantidade_total); ?> un.</span><strong>R$ <?php echo e(number_format($item->faturamento, 2, ',', '.')); ?></strong></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p>Sem vendas.</p><?php endif; ?></div>
    </div>
    <h2>Pedidos</h2>
    <div class="table-wrap"><table><thead><tr><th>#</th><th>Cliente</th><th>Data</th><th>Status</th><th>Total</th></tr></thead><tbody><?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($order->id); ?></td><td><?php echo e($order->user->nome ?? 'Cliente'); ?></td><td><?php echo e($order->data_pedido->format('d/m/Y')); ?></td><td><?php echo e($order->status_pagamento); ?></td><td>R$ <?php echo e(number_format($order->valor_total, 2, ',', '.')); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody></table></div>
    <?php echo e($orders->links()); ?>

</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\projeto\duhype_laravel\resources\views/admin/finance.blade.php ENDPATH**/ ?>