@extends('layouts.auth')
@section('titulo', 'Entrar')
@section('conteudo')
<h2 class="h4 mb-4">Entrar</h2>
@if($errors->has('email'))<div class="alert alert-danger">{{ $errors->first('email') }}</div>@endif
<form method="POST" action="{{ route('login.submit') }}">
  @csrf
  <div class="mb-3">
    <label class="form-label" for="email">E-mail *</label>
    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required data-autofoco>
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="mb-3">
    <label class="form-label" for="password">Senha *</label>
    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <button class="btn btn-caramelo w-100">Entrar</button>
</form>
<p class="text-center mt-3 mb-0">Não tem conta? <a href="{{ route('usuario.criar') }}" class="text-decoration-none fw-semibold">Cadastre-se</a></p>
@endsection
