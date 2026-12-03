@extends('animabr.layout')
@section('title', 'Painel administrativo')
@section('content')
<header class="category-header admin-header"><span class="eyebrow">Gerenciamento</span><h1>Catálogo ANIMABR</h1><form method="post" action="{{ route('admin.logout') }}">@csrf<button type="submit">Sair</button></form></header>
<section class="admin-layout">
    <form class="admin-form" method="post" action="{{ route('admin.catalog.store') }}">
        @csrf
        @if (session('success'))<div class="form-success">{{ session('success') }}</div>@endif
        @if ($errors->any())<div class="form-error">{{ $errors->first() }}</div>@endif
        <h2>Adicionar registro</h2>
        <label>Título* <input name="title" required value="{{ old('title') }}"></label>
        <label>Categoria* <select name="type" required>@foreach (\App\Http\Controllers\CatalogController::CATEGORIES as $type => $label)<option value="{{ $type }}">{{ $label }}</option>@endforeach<option value="timeline">Linha do tempo</option><option value="manga">Mangás brasileiros</option></select></label>
        <label>Resumo* <textarea name="summary" required maxlength="1000">{{ old('summary') }}</textarea></label>
        <div class="form-grid">
            <label>Ano <input name="year" type="number" min="1800" max="2100"></label>
            <label>Status <input name="status"></label>
            <label>Gênero <input name="genre"></label>
            <label>Técnica <input name="technique"></label>
            <label>Plataforma <input name="platform"></label>
            <label>Estúdio <input name="studio"></label>
            <label>Criador <input name="creator"></label>
            <label>ID do vídeo YouTube <input name="featured_video" maxlength="30"></label>
        </div>
        <label>Link oficial, canal ou acesso <input name="official_url" type="url" placeholder="https://..."></label>
        <label>Rede social <input name="social_url" type="url" placeholder="https://..."></label>
        <label>URL da imagem <input name="image" type="url"></label>
        <label>Descrição completa <textarea name="description"></textarea></label>
        <label class="check"><input type="checkbox" name="verified" value="1"> Informações verificadas</label>
        <label class="check"><input type="checkbox" name="featured" value="1"> Em destaque</label>
        <button class="primary-button" type="submit">Adicionar ao catálogo</button>
    </form>
    <div class="admin-list">
        <h2>Registros existentes</h2>
        @foreach ($entries as $entry)
            <article><div><strong>{{ $entry->title }}</strong><small>{{ \App\Http\Controllers\CatalogController::CATEGORIES[$entry->type] ?? 'Linha do tempo' }} · {{ $entry->year ?: 'Ano não informado' }}</small></div><div class="admin-actions"><a href="{{ route('admin.catalog.edit', $entry) }}">Editar</a><form method="post" action="{{ route('admin.catalog.destroy', $entry) }}" onsubmit="return confirm('Excluir este registro?')">@csrf @method('DELETE')<button type="submit">Excluir</button></form></div></article>
        @endforeach
        <div class="pagination">{{ $entries->links() }}</div>
    </div>
</section>
@endsection
