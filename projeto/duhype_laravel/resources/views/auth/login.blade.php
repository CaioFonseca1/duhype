@extends('layouts.app')

@section('title', 'Login | DU.HYPE')

@section('content')
<section class="auth-card">
    <span class="eyebrow">Acesse sua conta</span>
    <h1>Entrar</h1>

    <form method="POST" action="{{ route('login.store') }}" class="form-grid">
        @csrf

        <input type="hidden" name="redirect" value="{{ request('redirect') ?? old('redirect') }}">

        <label>
            E-mail
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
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
    <a class="btn btn-secondary" href="{{ route('register') }}">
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
@endsection
