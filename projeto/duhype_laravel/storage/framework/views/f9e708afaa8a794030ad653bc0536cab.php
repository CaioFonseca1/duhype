<?php $__env->startSection('title', 'Estoque | DU.HYPE'); ?>
<?php $__env->startSection('content'); ?>
<section class="section">
    <div class="section-heading"><span class="eyebrow">Admin</span><h1>Estoque</h1></div>
    <form method="POST" action="<?php echo e(route('admin.stock.update')); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
    <div class="table-wrap"><table><thead><tr><th>Produto</th><th>Tamanho</th><th>Quantidade</th><th>Preço</th></tr></thead><tbody>
        <?php $__currentLoopData = $stocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr><td><?php echo e($stock->product->nome ?? '-'); ?></td><td><?php echo e($stock->tamanho); ?></td><td><input type="number" min="0" name="stocks[<?php echo e($stock->id); ?>][quantidade]" value="<?php echo e($stock->quantidade); ?>"></td><td><input type="number" min="0" step="0.01" name="stocks[<?php echo e($stock->id); ?>][preco]" value="<?php echo e($stock->preco); ?>"></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody></table></div>
    <button class="btn btn-primary" type="submit">Salvar estoque</button>
    </form>
    <?php echo e($stocks->links()); ?>

</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\projeto\duhype_laravel\resources\views/admin/stock.blade.php ENDPATH**/ ?>