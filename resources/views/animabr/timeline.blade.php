@extends('animabr.layout')
@section('title', 'Linha do tempo')
@section('content')
<header class="category-header"><span class="eyebrow">História e memória</span><h1>Linha do tempo da animação brasileira</h1><p>Navegue pelos marcos históricos da produção nacional.</p></header>
<section class="timeline-page">
    @foreach ($events->groupBy(fn ($event) => $event->year ? intdiv((int) $event->year, 10) * 10 : 'Sem data') as $decade => $decadeEvents)
        <section class="timeline-decade">
            <h2>{{ is_numeric($decade) ? $decade . 's' : $decade }}</h2>
            <div class="timeline-list">
                @foreach ($decadeEvents as $event)
                    <article><time>{{ $event->year ?: 'Ano em pesquisa' }}</time><div><span class="timeline-dot"></span><h3>{{ $event->title }}</h3><p>{{ $event->summary }}</p></div></article>
                @endforeach
            </div>
        </section>
    @endforeach
    @if ($events->isEmpty())<div class="empty-state"><h2>Sem marcos cadastrados</h2></div>@endif
</section>
@endsection
