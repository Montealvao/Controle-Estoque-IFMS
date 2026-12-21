<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContaReceberRequest;
use App\Models\ContaReceber;
use App\Models\Venda;
use App\Repositories\ContaReceberRepositorio;
use App\Repositories\UsuarioRepositorio;
use App\Services\ContaReceberService;
use Illuminate\Http\Request;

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

    public function relatorio(Request $request)
    {
        $dataInicio = $request->input('data_inicio');
        $dataFim = $request->input('data_fim');

        $queryBase = ContaReceber::with(['cliente', 'venda'])
            ->when($dataInicio || $dataFim, function ($query) use ($dataInicio, $dataFim) {
                $query->whereHas('venda', function ($vq) use ($dataInicio, $dataFim) {
                    if ($dataInicio) {
                        $vq->whereDate('data', '>=', $dataInicio);
                    }
                    if ($dataFim) {
                        $vq->whereDate('data', '<=', $dataFim);
                    }
                });
            });

        $hoje = now()->toDateString();

        $totalNaoPagosVencidos = (clone $queryBase)
            ->whereNull('data_pagamento')
            ->whereDate('data_vencimento', '<', $hoje)
            ->sum('valor');

        $totalNaoPagosAVencer = (clone $queryBase)
            ->whereNull('data_pagamento')
            ->whereDate('data_vencimento', '>=', $hoje)
            ->sum('valor');

        $totalPagos = (clone $queryBase)
            ->whereNotNull('data_pagamento')
            ->sum('valor');

        $contas = $queryBase
            ->orderBy('data_vencimento')
            ->paginate(10)
            ->withQueryString();

        return view('contas-receber.relatorio', compact(
            'contas',
            'dataInicio',
            'dataFim',
            'totalNaoPagosVencidos',
            'totalNaoPagosAVencer',
            'totalPagos'
        ));
    }
}
