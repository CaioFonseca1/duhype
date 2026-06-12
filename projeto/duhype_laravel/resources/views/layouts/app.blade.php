<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DU.HYPE')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('home') }}">DU<span>.</span>HYPE</a>
    <nav class="main-nav">
        <a href="{{ route('home') }}">Início</a>
        <a href="{{ route('pages.brands') }}">Marcas</a>
        <a href="{{ route('pages.news') }}">Novidades</a>
        <a href="{{ route('pages.feed') }}">Feed</a>
        <a href="{{ route('pages.libras') }}">Libras</a>
    </nav>
    <div class="nav-actions">
        <a class="cart-link" href="{{ route('cart.index') }}">Carrinho <strong>{{ $cartCount ?? 0 }}</strong></a>
        @if(session('usuario'))
            @if(data_get(session('usuario'), 'is_admin'))
                <a href="{{ route('admin.dashboard') }}">Admin</a>
            @else
                <a href="{{ route('account.orders') }}">Pedidos</a>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="inline-form">
                @csrf
                <button type="submit" class="link-button">Sair</button>
            </form>
        @else
            <a href="{{ route('login') }}">Entrar</a>
        @endif
    </div>
</header>

<main class="page-shell">
    @foreach(['success', 'error', 'warning'] as $type)
        @if(session($type))
            <div class="alert alert-{{ $type }}">{{ session($type) }}</div>
        @endif
    @endforeach

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Confira os campos:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="site-footer">
    <strong>DU.HYPE</strong>
    <span>© 2026 DU.HYPE - Todos os direitos reservados</span>
</footer>
</body>
</html>
