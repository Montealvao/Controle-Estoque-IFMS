<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
use App\Repositories\UsuarioRepositorio;

class ClienteController extends Controller
{
    private function __construct(
        private UsuarioRepositorio $usuarioRepositorio
    ) {}

    public function index(UsuarioRequest $request){
        $busca = $request->busca;

        $clientes = $this->usuarioRepositorio->buscarClientes($busca);

        return view('cliente.catagolo', compact('clientes'));
    }
}
