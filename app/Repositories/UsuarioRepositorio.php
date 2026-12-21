<?php

namespace App\Repositories;

use App\Enums\EPapel;
use App\Models\Usuario;

class UsuarioRepositorio
{
    private function buscarUsuarioPorPerfil(?string $busca, EPapel $perfil)
    {
        $usuarios = Usuario::query()
            ->buscar($busca)
            ->whereHas('papel', function ($query) use ($perfil) {
                $query->where('nome', $perfil->value);
            })
            ->where('ativo', 1)
            ->paginate(10)
            ->withQueryString();

        return $usuarios;
    }

    public function buscarAdministradores(?string $busca = null)
    {
        return $this->buscarUsuarioPorPerfil($busca, EPapel::ADMINISTRADOR);
    }
    
    public function buscarClientes(?string $busca = null)
    {
        return $this->buscarUsuarioPorPerfil($busca, EPapel::CLIENTE);
    }
    
    public function buscarFornecedores(?string $busca = null)
    {
        return $this->buscarUsuarioPorPerfil($busca, EPapel::FORNECEDOR);
    }

}
