@extends('animabr.layout')
@section('title', $entry->title)
@section('meta_description', $entry->summary)
@section('content')
<article class="detail-hero" style="--accent: {{ $entry->accent ?: '#ffb52e' }}">
    <div class="detail-copy">
        <a class="back-link" href="{{ route('category', $entry->type) }}">← {{ \App\Http\Controllers\CatalogController::CATEGORIES[$entry->type] ?? 'Catálogo' }}</a>
        <span class="eyebrow">{{ \App\Http\Controllers\CatalogController::CATEGORIES[$entry->type] ?? 'Registro' }}</span>
        <h1>{{ $entry->title }}</h1>
        <p class="lead">{{ $entry->summary }}</p>
        <div class="detail-tags">
            @if ($entry->year)<span>{{ $entry->year }}</span>@endif
            @if ($entry->status)<span>{{ $entry->status }}</span>@endif
            @if ($entry->genre)<span>{{ $entry->genre }}</span>@endif
        </div>
    </div>
    <div class="detail-art">
        @if ($entry->image)<img src="{{ $entry->image }}" alt="{{ $entry->title }}">@else<span>{{ mb_substr($entry->title, 0, 1) }}</span>@endif
    </div>
</article>
<section class="detail-layout">
    <div class="detail-main">
        @if ($entry->featured_video)
            <div class="video-shell">
                <iframe src="https://www.youtube-nocookie.com/embed/{{ e($entry->featured_video) }}" title="Vídeo em destaque" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        @endif
        <div class="info-block"><h2>Sobre</h2><p>{{ $entry->description ?: $entry->summary }}</p></div>
        @if ($entry->sources)
            <div class="info-block"><h2>Fontes e referências</h2><ul>@foreach ($entry->sources as $source)<li>{{ is_array($source) ? ($source['name'] ?? $source['url'] ?? '') : $source }}</li>@endforeach</ul></div>
        @endif
        @if (!$entry->verified)<div class="verification-note"><strong>Registro em verificação.</strong> Algumas informações podem ser ampliadas ou corrigidas por meio do painel administrativo.</div>@endif
    </div>
    <aside class="facts">
        <h2>Ficha informativa</h2>
        @foreach ([['Ano', $entry->year], ['Status', $entry->status], ['Gênero', $entry->genre], ['Técnica', $entry->technique], ['Plataforma', $entry->platform], ['Estúdio', $entry->studio], ['Criador', $entry->creator]] as [$label, $value])
            @if ($value)<dl><dt>{{ $label }}</dt><dd>{{ $value }}</dd></dl>@endif
        @endforeach
        @if ($entry->official_url)
            <a class="primary-button external-link" href="{{ $entry->official_url }}" target="_blank" rel="noopener noreferrer">
                {{ $entry->type === 'channels' ? 'Acessar canal' : 'Acessar link oficial' }} ↗
            </a>
        @endif
        @if ($entry->social_url)
            <a class="secondary-button external-link" href="{{ $entry->social_url }}" target="_blank" rel="noopener noreferrer">Acessar rede social ↗</a>
        @endif
    </aside>
</section>
@if ($related->isNotEmpty())
<section class="page-section"><div class="section-heading"><div><span class="eyebrow">Continue explorando</span><h2>Relacionados</h2></div></div>@include('animabr.cards', ['entries' => $related])</section>
@endif
@endsection
