<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContaReceberRequest;
use App\Models\Venda;
use App\Repositories\ContaReceberRepositorio;
use App\Repositories\UsuarioRepositorio;
use App\Services\ContaReceberService;

class ContaReceberController extends Controller
{
    public function __construct(
        private ContaReceberRepositorio $contaReceberRepositorio,
        private ContaReceberService $contaReceberService,
        private UsuarioRepositorio $usuarioRepositorio
    ) {
    }

    public function index()
    {
        $contasReceber = $this->contaReceberRepositorio->todas();

        return view('contas-receber.index', compact('contasReceber'));
    }

    public function create()
    {
        $clientes = $this->usuarioRepositorio->buscarClientes(null);
        $vendas = Venda::with('cliente')->get();

        return view('contas-receber.create', compact('clientes', 'vendas'));
    }

    public function store(ContaReceberRequest $request)
    {
        $this->contaReceberService->create($request->validated());

        return redirect()->route('admin.contas-receber.index')
            ->with('success', 'Conta a receber lançada com sucesso.');
    }

    public function receber(int $id)
    {
        $this->contaReceberService->registrarRecebimento($id);

        return redirect()->route('admin.contas-receber.index')
            ->with('success', 'Recebimento registrado com sucesso.');
    }
}
