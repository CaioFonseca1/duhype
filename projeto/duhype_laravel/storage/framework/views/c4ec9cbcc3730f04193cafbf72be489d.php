<?php $__env->startSection('title', 'Produtos admin | DU.HYPE'); ?>
<?php $__env->startSection('content'); ?>
<section class="section">
    <div class="section-heading split">
        <div><span class="eyebrow">Admin</span><h1>Produtos</h1></div>
        <a class="btn btn-primary" href="<?php echo e(route('admin.products.create')); ?>">Novo produto</a>
    </div>
    <form class="filters" method="GET"><input type="search" name="busca" value="<?php echo e(request('busca')); ?>" placeholder="Buscar produto"><button class="btn btn-secondary">Buscar</button></form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Imagem</th><th>Produto</th><th>Marca</th><th>Categoria</th><th>Estoque</th><th>Preço mínimo</th><th>Ações</th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><img class="preview-thumb" src="<?php echo e($product->imagem_url); ?>" alt="<?php echo e($product->nome); ?>"></td>
                    <td><?php echo e($product->nome); ?></td>
                    <td><?php echo e($product->marca); ?></td>
                    <td><?php echo e($product->categoria); ?></td>
                    <td><?php echo e($product->stockSizes->sum('quantidade')); ?></td>
                    <td><?php echo e($product->preco_minimo ? 'R$ '.number_format($product->preco_minimo, 2, ',', '.') : '-'); ?></td>
                    <td class="actions"><a href="<?php echo e(route('admin.products.edit', $product)); ?>">Editar</a><form method="POST" action="<?php echo e(route('admin.products.destroy', $product)); ?>" onsubmit="return confirm('Remover produto?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="link-button danger">Excluir</button></form></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <?php echo e($products->links()); ?>

</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\projeto\duhype_laravel\resources\views/admin/products/index.blade.php ENDPATH**/ ?>