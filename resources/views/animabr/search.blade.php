@extends('animabr.layout')
@section('title', 'Pesquisa')
@section('content')
<header class="category-header">
    <span class="eyebrow">Busca global</span><h1>Encontrar no ANIMABR</h1>
</header>
<section class="search-page">
    <form action="{{ route('search') }}" method="get" role="search">
        <input name="q" value="{{ $term }}" type="search" placeholder="Produções, personagens, dubladores, estúdios..." autofocus>
        <button type="submit">Pesquisar</button>
    </form>
    @if ($term)
        @if ($entries->isEmpty())
            <div class="empty-state"><h2>Sem resultados para “{{ $term }}”</h2><p>Tente reduzir o termo ou pesquisar por categoria.</p></div>
        @else
            <div class="results-meta">{{ $entries->total() }} resultados</div>
            @include('animabr.cards', ['entries' => $entries])
            <div class="pagination">{{ $entries->links() }}</div>
        @endif
    @else
        <div class="search-suggestions">@foreach ([['Séries', 'series'], ['Filmes', 'films'], ['Dubladores', 'dubbers'], ['Estúdios', 'studios'], ['Criadores', 'creators']] as [$label, $type])<a href="{{ route('category', $type) }}">{{ $label }} →</a>@endforeach</div>
    @endif
</section>
@endsection
