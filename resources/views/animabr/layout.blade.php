<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101014">
    <meta name="description" content="@yield('meta_description', 'ANIMABR — Enciclopédia da animação brasileira')">
    <title>@yield('title', 'ANIMABR') — Animação Brasileira</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('build/assets/app.css') }}">
    @endif
</head>
<body>
    <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}" aria-label="ANIMABR — início">
            <span class="brand-mark">A</span>
            <span>ANIMA<span>BR</span></span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav">Menu</button>
        <nav id="main-nav" class="main-nav" aria-label="Categorias">
            <a href="{{ route('home') }}">Início</a>
            <a href="{{ route('category', 'channels') }}">Canais</a>
            <a href="{{ route('category', 'series') }}">Séries</a>
            <a href="{{ route('category', 'films') }}">Filmes</a>
            <a href="{{ route('category', 'shorts') }}">Curtas</a>
            <a href="{{ route('category', 'classics') }}">Clássicos</a>
            <a href="{{ route('category', 'comics') }}">Quadrinhos</a>
            <a href="{{ route('category', 'manga') }}">Mangás brasileiros</a>
            <a href="{{ route('category', 'dubbers') }}">Dubladores</a>
            <a href="{{ route('category', 'studios') }}">Estúdios</a>
            <a href="{{ route('category', 'creators') }}">Criadores</a>
            <a href="{{ route('timeline') }}">Linha do tempo</a>
        </nav>
        <div class="header-actions">
            <button class="icon-button theme-toggle" type="button" aria-label="Alternar tema">☼</button>
            <a class="icon-button search-toggle" href="{{ route('search') }}" aria-label="Pesquisar">⌕</a>
        </div>
    </header>

    <main id="conteudo">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div>
            <a class="brand" href="{{ route('home') }}"><span class="brand-mark">A</span><span>ANIMA<span>BR</span></span></a>
            <p>A enciclopédia da animação brasileira.</p>
        </div>
        <nav aria-label="Rodapé">
            <a href="{{ route('timeline') }}">Linha do tempo</a>
            <a href="{{ route('search') }}">Pesquisa</a>
            <a href="{{ route('admin.login') }}">Administração</a>
        </nav>
    </footer>
</body>
</html>
