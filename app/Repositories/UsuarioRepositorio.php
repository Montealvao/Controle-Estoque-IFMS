<?php

namespace App\Repositories;

use App\Enums\EPapel;
use App\Models\Usuario;

class UsuarioRepositorio
{
    private function buscarUsuarioPorPerfil(string $busca, EPapel $perfil)
    {
        $usuarios = Usuario::query()
            ->buscar($busca)
            ->where('perfil', 'ilike', $perfil->value)
            ->where('ativo', 1)
            ->paginate(10)
            ->withQueryString();

        return $usuarios;
    }

    public function buscarAdministradores(string $busca)
    {
        return $this->buscarUsuarioPorPerfil($busca, EPapel::ADMINISTRADOR);
    }
    
    public function buscarClientes(string $busca)
    {
        return $this->buscarUsuarioPorPerfil($busca, EPapel::CLIENTE);
    }
    
    public function buscarFornecedores(string $busca)
    {
        return $this->buscarUsuarioPorPerfil($busca, EPapel::FORNECEDOR);
    }

}
