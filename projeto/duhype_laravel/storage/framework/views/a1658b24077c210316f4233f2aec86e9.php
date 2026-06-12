<?php $__env->startSection('title', 'Login | DU.HYPE'); ?>

<?php $__env->startSection('content'); ?>
<section class="auth-card">
    <span class="eyebrow">Acesse sua conta</span>
    <h1>Entrar</h1>

    <form method="POST" action="<?php echo e(route('login.store')); ?>" class="form-grid">
        <?php echo csrf_field(); ?>

        <input type="hidden" name="redirect" value="<?php echo e(request('redirect') ?? old('redirect')); ?>">

        <label>
            E-mail
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus>
        </label>

        <label>
            Senha
            <input type="password" name="senha" required>
        </label>

        <button class="btn btn-primary" type="submit">
            Entrar
        </button>
    </form>

<div style="display: grid; gap: 10px; margin-top: 18px;">
    <a class="btn btn-secondary" href="<?php echo e(route('register')); ?>">
        Criar nova conta
    </a>

    <p class="muted">
        Ou entre com qualquer e-mail e senha para acessar como cliente comum.
    </p>
</div>

    <p class="muted">
        Login cliente de teste: <strong>cliente@duhype.com</strong> / <strong>cliente123</strong>
    </p>

    <p class="muted">
        Login admin: <strong>admin@duhype.com</strong> / <strong>admin123</strong>
    </p>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\projeto\duhype_laravel\resources\views/auth/login.blade.php ENDPATH**/ ?>