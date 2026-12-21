<?php

namespace App\Http\Controllers;

use App\Enums\EPapel;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Usuario;
use App\Repositories\OrcamentoCompraRepositorio;

class PainelController extends Controller
{
    public function __construct(
        private OrcamentoCompraRepositorio $orcamentoCompraRepositorio
    ) {
    }

    public function admin()
    {
        $totalProdutos = Produto::count();
        $totalFornecedores = Usuario::whereHas('papel', fn($q) => $q->where('nome', EPapel::FORNECEDOR->value))->count();
        $totalCategorias = Categoria::count();
        $orcamentosEmAberto = $this->orcamentoCompraRepositorio->todos()->whereIn('estado', ['aguardando_proposta', 'em_analise'])->count();

        $produtosRecentes = Produto::with('categoria')->latest()->take(5)->get();
        $fornecedoresRecentes = Usuario::whereHas('papel', fn($q) => $q->where('nome', EPapel::FORNECEDOR->value))
            ->latest()->take(5)->get();
        $orcamentosRecentes = $this->orcamentoCompraRepositorio->todos()->take(5);
        $categorias = Categoria::orderBy('nome')->get();

        return view('admin.index', compact(
            'totalProdutos',
            'totalFornecedores',
            'totalCategorias',
            'orcamentosEmAberto',
            'produtosRecentes',
            'fornecedoresRecentes',
            'orcamentosRecentes',
            'categorias'
        ));
    }
}
