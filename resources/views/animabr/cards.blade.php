<div class="card-grid">
    @foreach ($entries as $entry)
        <a class="catalog-card reveal" href="{{ route('detail', [$entry->type, $entry->slug]) }}">
            <div class="poster" style="--accent: {{ $entry->accent ?: '#ffb52e' }}">
                @if ($entry->image)
                    <img src="{{ $entry->image }}" alt="" loading="lazy">
                @else
                    <span class="poster-monogram">{{ mb_substr($entry->title, 0, 1) }}</span>
                @endif
                @if (!$entry->verified)
                    <span class="status-tag">Em verificação</span>
                @endif
            </div>
            <div class="card-body">
                <span class="card-type">{{ \App\Http\Controllers\CatalogController::CATEGORIES[$entry->type] ?? 'Linha do tempo' }}</span>
                <h3>{{ $entry->title }}</h3>
                <p>{{ $entry->year ? $entry->year . ' · ' : '' }}{{ $entry->genre ?: $entry->status }}</p>
            </div>
        </a>
    @endforeach
</div>
