@extends('animabr.layout')
@section('title', 'Acesso administrativo')
@section('content')
<section class="auth-page">
    <form method="post" action="{{ route('admin.login.submit') }}" class="auth-card">
        @csrf
        <span class="eyebrow">Área protegida</span><h1>Entrar no painel</h1>
        @if ($errors->any())<div class="form-error">{{ $errors->first() }}</div>@endif
        <label for="password">Senha administrativa</label>
        <input id="password" name="password" type="password" required>
        <button class="primary-button" type="submit">Acessar</button>
    </form>
</section>
@endsection
