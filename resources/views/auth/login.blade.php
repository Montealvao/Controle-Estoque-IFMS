@extends('layouts.auth')
@section('titulo', 'Entrar')
@section('conteudo')

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<h2 class="h4 mb-4">Entrar</h2>
<form id="fl" action="{{ route('login.submit') }}" method="post">
  @csrf
  <x-campo id="email" label="E-mail" type="email" name="email" />
  <x-campo id="senha" label="Senha" type="password" name="password" minlength="6" />
  <div class="d-flex justify-content-between mb-3">
    <a href="{{ url('/recuperar-senha') }}">Esqueci a senha</a>
  </div>
  <button class="btn btn-success w-100">Entrar</button>
</form>
<p class="text-center mt-3 mb-0">Não tem conta?
  <a href="{{ url('/cadastro') }}">Cadastre-se</a>
</p>
@endsection