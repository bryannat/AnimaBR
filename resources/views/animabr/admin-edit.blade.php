@extends('animabr.layout')
@section('title', 'Editar registro')
@section('content')
<header class="category-header"><span class="eyebrow">Gerenciamento</span><h1>Editar {{ $entry->title }}</h1></header>
<section class="admin-layout">
    <form class="admin-form" method="post" action="{{ route('admin.catalog.update', $entry) }}">
        @csrf @method('PUT')
        @if ($errors->any())<div class="form-error">{{ $errors->first() }}</div>@endif
        <label>Título* <input name="title" required value="{{ old('title', $entry->title) }}"></label>
        <label>Categoria* <select name="type" required>@foreach (\App\Http\Controllers\CatalogController::CATEGORIES as $type => $label)<option value="{{ $type }}" @selected(old('type', $entry->type) === $type)>{{ $label }}</option>@endforeach<option value="timeline" @selected(old('type', $entry->type) === 'timeline')>Linha do tempo</option></select></label>
        <label>Resumo* <textarea name="summary" required maxlength="1000">{{ old('summary', $entry->summary) }}</textarea></label>
        <label>Descrição <textarea name="description">{{ old('description', $entry->description) }}</textarea></label>
        <div class="form-grid">
            <label>Ano <input name="year" type="number" min="1800" max="2100" value="{{ old('year', $entry->year) }}"></label>
            <label>Status <input name="status" value="{{ old('status', $entry->status) }}"></label>
            <label>Gênero <input name="genre" value="{{ old('genre', $entry->genre) }}"></label>
            <label>Técnica <input name="technique" value="{{ old('technique', $entry->technique) }}"></label>
            <label>Plataforma <input name="platform" value="{{ old('platform', $entry->platform) }}"></label>
            <label>Estúdio <input name="studio" value="{{ old('studio', $entry->studio) }}"></label>
            <label>Criador <input name="creator" value="{{ old('creator', $entry->creator) }}"></label>
            <label>ID do vídeo YouTube <input name="featured_video" maxlength="30" value="{{ old('featured_video', $entry->featured_video) }}"></label>
        </div>
        <label>Link oficial, canal ou acesso <input name="official_url" type="url" value="{{ old('official_url', $entry->official_url) }}"></label>
        <label>Rede social <input name="social_url" type="url" value="{{ old('social_url', $entry->social_url) }}"></label>
        <label>URL da imagem <input name="image" type="url" value="{{ old('image', $entry->image) }}"></label>
        <label>Cor de destaque <input name="accent" value="{{ old('accent', $entry->accent) }}"></label>
        <label class="check"><input type="checkbox" name="verified" value="1" @checked($entry->verified)> Informações verificadas</label>
        <label class="check"><input type="checkbox" name="featured" value="1" @checked($entry->featured)> Em destaque</label>
        <button class="primary-button" type="submit">Salvar alterações</button>
    </form>
</section>
@endsection
