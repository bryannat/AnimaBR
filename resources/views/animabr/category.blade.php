@extends('animabr.layout')
@section('title', $title)
@section('content')
<header class="category-header">
    <span class="eyebrow">Catálogo ANIMABR</span>
    <h1>{{ $title }}</h1>
    @if ($type === 'channels')
        <p>Canais brasileiros para conhecer, em ordem alfabética — uma curadoria inicial, não um ranking de audiência. Use os filtros para explorar animação 2D, 3D, musical, educativa e independente.</p>
    @else
        <p>Explore registros organizados por período, categoria e informações disponíveis.</p>
    @endif
</header>
<section class="category-layout">
    <aside class="filters">
        <form method="get">
            <label for="filter-q">Pesquisar nesta categoria</label>
            <input id="filter-q" name="q" value="{{ request('q') }}" type="search" placeholder="Buscar...">
            @foreach ($filters as $filter => $options)
                @if ($options->isNotEmpty())
                    <label for="{{ $filter }}">{{ match($filter) { 'year' => 'Ano', 'genre' => 'Gênero', 'technique' => 'Técnica', 'platform' => 'Plataforma', 'studio' => 'Estúdio', 'creator' => 'Criador', 'status' => 'Status', default => $filter } }}</label>
                    <select id="{{ $filter }}" name="{{ $filter }}">
                        <option value="">Todos</option>
                        @foreach ($options as $option)<option value="{{ $option }}" @selected(request($filter) == $option)>{{ $option }}</option>@endforeach
                    </select>
                @endif
            @endforeach
            <button class="primary-button" type="submit">Aplicar filtros</button>
        </form>
    </aside>
    <div>
        <div class="results-meta">{{ $entries->total() }} {{ \Illuminate\Support\Str::plural('registro', $entries->total()) }}</div>
        @if ($entries->isEmpty())
            <div class="empty-state"><h2>Nenhum registro encontrado</h2><p>Tente outro filtro ou termo de pesquisa.</p></div>
        @else
            @include('animabr.cards', ['entries' => $entries])
            <div class="pagination">{{ $entries->links() }}</div>
        @endif
    </div>
</section>
@endsection
