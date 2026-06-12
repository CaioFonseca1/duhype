<?php $__env->startSection('title', $produto->nome.' | DU.HYPE'); ?>

<?php $__env->startSection('content'); ?>
<section class="product-detail">
    <div class="detail-image">
        <img src="<?php echo e($produto->imagem_url); ?>" alt="<?php echo e($produto->nome); ?>">
    </div>

    <div class="detail-info">
        <span class="pill"><?php echo e($produto->marca); ?> · <?php echo e(ucfirst($produto->categoria)); ?></span>

        <h1><?php echo e($produto->nome); ?></h1>

        <p><?php echo e($produto->descricao); ?></p>

        <?php if(session('usuario')): ?>
            <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="buy-box">
                <?php echo csrf_field(); ?>

                <label for="stock_id">Escolha o tamanho</label>
                <select name="stock_id" id="stock_id" required>
                    <?php $__currentLoopData = $produto->stockSizes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($stock->id); ?>" <?php if($stock->quantidade <= 0): echo 'disabled'; endif; ?>>
                            <?php echo e($stock->tamanho); ?> · R$ <?php echo e(number_format($stock->preco, 2, ',', '.')); ?> · <?php echo e($stock->quantidade); ?> un.
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <label for="quantidade">Quantidade</label>
                <input type="number" id="quantidade" name="quantidade" min="1" value="1" required>

                <button class="btn btn-primary" type="submit">
                    Adicionar ao carrinho
                </button>
            </form>
        <?php else: ?>
            <div class="buy-box">
                <a class="btn btn-primary" href="<?php echo e(route('login', ['redirect' => url()->current()])); ?>">
                    Faça login para continuar
                </a>

                <a class="btn btn-secondary" href="<?php echo e(route('register')); ?>">
                    Criar cadastro
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php if($related->isNotEmpty()): ?>
<section class="section">
    <div class="section-heading">
        <span class="eyebrow">Relacionados</span>
        <h2>Você também pode gostar</h2>
    </div>

    <div class="product-grid">
        <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\projeto\duhype_laravel\resources\views/products/show.blade.php ENDPATH**/ ?>