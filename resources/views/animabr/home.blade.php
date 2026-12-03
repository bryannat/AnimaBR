@extends('animabr.layout')
@section('title', 'Início')
@section('content')
<section class="hero" aria-label="Destaques">
    <div class="hero-track">
        @forelse ($featured as $index => $entry)
            <article class="hero-slide {{ $index === 0 ? 'active' : '' }}" style="--accent: {{ $entry->accent ?: '#ffb52e' }}">
                <div class="hero-copy">
                    <span class="eyebrow">Destaque {{ $index + 1 }}</span>
                    <h1>{{ $entry->title }}</h1>
                    <p>{{ $entry->summary }}</p>
                    <div class="hero-meta">
                        @if ($entry->year)<span>{{ $entry->year }}</span>@endif
                        <span>{{ \App\Http\Controllers\CatalogController::CATEGORIES[$entry->type] ?? 'Registro' }}</span>
                    </div>
                    <a class="primary-button" href="{{ route('detail', [$entry->type, $entry->slug]) }}">Ver detalhes <span>→</span></a>
                </div>
                <div class="hero-art" aria-hidden="true">
                    <span>{{ mb_substr($entry->title, 0, 1) }}</span>
                </div>
            </article>
        @empty
            <article class="hero-slide active" style="--accent: #ffb52e">
                <div class="hero-copy"><span class="eyebrow">Acervo nacional</span><h1>Explore a animação brasileira</h1><p>Uma enciclopédia em constante expansão.</p></div>
            </article>
        @endforelse
    </div>
    @if ($featured->count() > 1)
        <div class="hero-controls" aria-label="Controle do banner">
            <button type="button" data-hero-prev aria-label="Banner anterior">←</button>
            <span class="hero-dots">@for ($i = 0; $i < $featured->count(); $i++)<i class="{{ $i === 0 ? 'active' : '' }}"></i>@endfor</span>
            <button type="button" data-hero-next aria-label="Próximo banner">→</button>
        </div>
    @endif
</section>

<section class="page-section search-banner">
    <form action="{{ route('search') }}" method="get" role="search">
        <label for="global-search">Pesquisar no acervo</label>
        <div><input id="global-search" name="q" type="search" placeholder="Produções, personagens, profissionais..." autocomplete="off"><button type="submit">Buscar</button></div>
    </form>
</section>

@foreach ($sections as $section)
    @php([$label, $entries] = $section)
    <section class="page-section">
        <div class="section-heading">
            <div><span class="eyebrow">Explore</span><h2>{{ $label }}</h2></div>
            <a href="{{ route('category', array_search($label, \App\Http\Controllers\CatalogController::CATEGORIES, true)) }}">Ver tudo →</a>
        </div>
        @include('animabr.cards', ['entries' => $entries])
    </section>
@endforeach

<section class="page-section">
    <div class="section-heading"><div><span class="eyebrow">Acervo</span><h2>Recentemente adicionados</h2></div></div>
    @include('animabr.cards', ['entries' => $recent])
</section>
@endsection
