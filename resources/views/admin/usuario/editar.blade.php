@extends('layouts.app')
@section('titulo', 'Editar usuário')
@section('conteudo')
<div class="d-flex align-items-center gap-2 mb-3"><h1 class="h3 mb-0">Editar usuário</h1><x-selo-perfil :perfil="$usuario->perfil" /></div>
<form class="card card-body" style="max-width:640px" method="POST" action="{{ route('admin.usuario.atualizar', $usuario->id) }}">
  @csrf @method('PUT')
  <x-campo name="nome" label="Nome" :value="$usuario->nome" data-autofoco />
  <x-campo name="documento" label="Documento" :value="$usuario->documento" />
  <x-campo name="email" label="E-mail" type="email" :value="$usuario->email" />
  <div class="row">
    <div class="col-md-6"><x-campo name="telefone" label="Telefone" :value="$usuario->telefone" /></div>
    <div class="col-md-6"><x-campo name="endereco" label="Endereço" :value="$usuario->endereco" /></div>
  </div>
  <x-campo name="senha" label="Nova senha" type="password" :req="false" ajuda="Deixe em branco para manter a senha atual." />
  <input type="hidden" name="perfil" value="{{ is_object($usuario->perfil) ? $usuario->perfil->value : $usuario->perfil }}">
  <div class="mt-3 d-flex gap-2">
    <button class="btn btn-caramelo">Salvar</button>
    <a class="btn btn-outline-secondary" href="{{ (is_object($usuario->perfil) ? $usuario->perfil->value : $usuario->perfil) === 'fornecedor' ? route('admin.fornecedores.index') : route('admin.clientes.index') }}">Cancelar</a>
  </div>
</form>
@endsection
