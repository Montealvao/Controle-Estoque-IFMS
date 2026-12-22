@extends('layouts.auth')
@section('titulo', 'Entrar')
@section('conteudo')
<h2 class="h4 mb-4">Entrar</h2>
<form method="POST" action="{{ route('login') }}">
  @csrf
  <x-campo name="email" label="E-mail" type="email" data-autofoco />
  <x-campo name="password" label="Senha" type="password" />
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="remember" id="remember">
      <label class="form-check-label small" for="remember">Lembrar-me</label>
    </div>
    @if (Route::has('password.request'))
      <a href="{{ route('password.request') }}" class="small text-decoration-none">Esqueceu a senha?</a>
    @endif
  </div>
  <button class="btn btn-caramelo w-100">Entrar</button>
</form>
<p class="text-center mt-3 mb-0">Não tem conta? <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Cadastre-se</a></p>
@endsection
