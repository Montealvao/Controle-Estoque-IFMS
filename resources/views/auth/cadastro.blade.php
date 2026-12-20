@extends('layouts.auth')
@section('titulo', 'Cadastro')
@section('conteudo')
<h2 class="h4 mb-4">Criar conta</h2>
<form action="{{ route('usuario.gravar') }}" method="post">
  @csrf
  <fieldset class="mb-3">
    <legend class="form-label fs-6">Tipo de conta</legend>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="perfil" id="c_cli" value="cliente" checked>
      <label class="form-check-label" for="c_cli">Cliente</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="perfil" id="c_for" value="fornecedor">
      <label class="form-check-label" for="c_for">Fornecedor</label>
    </div>
  </fieldset>
  
  <x-campo id="nome" label="Nome" name="nome" />
  <x-campo id="documento" label="Documento" name="documento" />
  <x-campo id="email" label="E-mail" type="email" name="email" />
  <x-campo id="telefone" label="Telefone" name="telefone" />
  <x-campo id="endereco" label="Endereço" name="endereco" />
  <x-campo id="senha" label="Senha" type="password" name="senha" />
  
  <button class="btn btn-success w-100">Cadastrar</button>
</form>
<p class="text-center mt-3 mb-0">
  Já tem conta?
  <a href="{{ url('/') }}">
    Entrar
  </a>
</p>
@endsection