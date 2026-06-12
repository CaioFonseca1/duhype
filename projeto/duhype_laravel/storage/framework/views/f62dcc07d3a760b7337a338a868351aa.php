<?php $__env->startSection('title', 'Admin | DU.HYPE'); ?>
<?php $__env->startSection('content'); ?>
<section class="section">
    <div class="section-heading split">
        <div><span class="eyebrow">Administração</span><h1>Dashboard</h1></div>
        <div class="admin-tabs">
            <a href="<?php echo e(route('admin.products.index')); ?>">Produtos</a>
            <a href="<?php echo e(route('admin.stock.index')); ?>">Estoque</a>
            <a href="<?php echo e(route('admin.finance.index')); ?>">Financeiro</a>
            <a href="<?php echo e(route('admin.orders.index')); ?>">Pedidos</a>
        </div>
    </div>
    <div class="stat-grid">
        <div class="stat"><span>Produtos</span><strong><?php echo e($stats['produtos']); ?></strong></div>
        <div class="stat"><span>Usuários</span><strong><?php echo e($stats['usuarios']); ?></strong></div>
        <div class="stat"><span>Pedidos</span><strong><?php echo e($stats['pedidos']); ?></strong></div>
        <div class="stat"><span>Faturamento</span><strong>R$ <?php echo e(number_format($stats['faturamento'], 2, ',', '.')); ?></strong></div>
        <div class="stat alert-stat"><span>Estoque baixo</span><strong><?php echo e($stats['estoque_baixo']); ?></strong></div>
    </div>
    <div class="dashboard-grid">
        <div class="panel"><h2>Pedidos recentes</h2><?php $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="summary-row"><span>#<?php echo e($order->id); ?> · <?php echo e($order->user->nome ?? 'Cliente'); ?></span><strong>R$ <?php echo e(number_format($order->valor_total, 2, ',', '.')); ?></strong></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
        <div class="panel"><h2>Estoque crítico</h2><?php $__currentLoopData = $lowStock; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="summary-row"><span><?php echo e($stock->product->nome ?? 'Produto'); ?> · <?php echo e($stock->tamanho); ?></span><strong><?php echo e($stock->quantidade); ?> un.</strong></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\projeto\duhype_laravel\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>