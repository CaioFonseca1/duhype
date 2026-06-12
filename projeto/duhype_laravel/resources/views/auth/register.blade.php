@extends('layouts.app')
@section('title', 'Cadastro | DU.HYPE')
@section('content')
<section class="auth-card">
    <span class="eyebrow">Conta</span>
    <h1>Criar cadastro</h1>
    <form method="POST" action="{{ route('register.store') }}" class="form-grid">
        @csrf
        <label>Nome <input type="text" name="nome" value="{{ old('nome') }}" required></label>
        <label>E-mail <input type="email" name="email" value="{{ old('email') }}" required></label>
        <label>Senha <input type="password" name="senha" required></label>
        <label>Confirmar senha <input type="password" name="senha_confirmation" required></label>
        <button class="btn btn-primary" type="submit">Cadastrar</button>
    </form>
</section>
@endsection
