<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'DU.HYPE'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?php echo e(route('home')); ?>">DU<span>.</span>HYPE</a>
    <nav class="main-nav">
        <a href="<?php echo e(route('home')); ?>">Início</a>
        <a href="<?php echo e(route('pages.brands')); ?>">Marcas</a>
        <a href="<?php echo e(route('pages.news')); ?>">Novidades</a>
        <a href="<?php echo e(route('pages.feed')); ?>">Feed</a>
        <a href="<?php echo e(route('pages.libras')); ?>">Libras</a>
    </nav>
    <div class="nav-actions">
        <a class="cart-link" href="<?php echo e(route('cart.index')); ?>">Carrinho <strong><?php echo e($cartCount ?? 0); ?></strong></a>
        <?php if(session('usuario')): ?>
            <?php if(data_get(session('usuario'), 'is_admin')): ?>
                <a href="<?php echo e(route('admin.dashboard')); ?>">Admin</a>
            <?php else: ?>
                <a href="<?php echo e(route('account.orders')); ?>">Pedidos</a>
            <?php endif; ?>
            <form action="<?php echo e(route('logout')); ?>" method="POST" class="inline-form">
                <?php echo csrf_field(); ?>
                <button type="submit" class="link-button">Sair</button>
            </form>
        <?php else: ?>
            <a href="<?php echo e(route('login')); ?>">Entrar</a>
        <?php endif; ?>
    </div>
</header>

<main class="page-shell">
    <?php $__currentLoopData = ['success', 'error', 'warning']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(session($type)): ?>
            <div class="alert alert-<?php echo e($type); ?>"><?php echo e(session($type)); ?></div>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-error">
            <strong>Confira os campos:</strong>
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer class="site-footer">
    <strong>DU.HYPE</strong>
    <span>© 2026 DU.HYPE - Todos os direitos reservados</span>
</footer>
</body>
</html>
<?php /**PATH F:\projeto\duhype_laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>