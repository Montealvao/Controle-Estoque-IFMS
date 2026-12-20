<?php

namespace App\Http\Controllers;

use App\Repositories\UsuarioRepositorio;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    private function __construct(
        private UsuarioRepositorio $usuarioRepositorio
    ) {}

    public function index(Request $request){
        $busca = $request->busca;

        $clientes = $this->usuarioRepositorio->buscarClientes($busca);

        return view('cliente.catagolo', compact('clientes'));
    }
}
