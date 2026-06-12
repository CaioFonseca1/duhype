<?php $__env->startSection('title', 'Cadastro | DU.HYPE'); ?>
<?php $__env->startSection('content'); ?>
<section class="auth-card">
    <span class="eyebrow">Conta</span>
    <h1>Criar cadastro</h1>
    <form method="POST" action="<?php echo e(route('register.store')); ?>" class="form-grid">
        <?php echo csrf_field(); ?>
        <label>Nome <input type="text" name="nome" value="<?php echo e(old('nome')); ?>" required></label>
        <label>E-mail <input type="email" name="email" value="<?php echo e(old('email')); ?>" required></label>
        <label>Senha <input type="password" name="senha" required></label>
        <label>Confirmar senha <input type="password" name="senha_confirmation" required></label>
        <button class="btn btn-primary" type="submit">Cadastrar</button>
    </form>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\projeto\duhype_laravel\resources\views/auth/register.blade.php ENDPATH**/ ?>