<?php

namespace App\Http\Controllers;

use App\Enums\EPapel;
use App\Models\Categoria;
use App\Models\Compra;
use App\Models\Produto;
use App\Models\Usuario;

class PainelController extends Controller
{
    public function admin()
    {
        $totalProdutos = Produto::count();
        $totalFornecedores = Usuario::whereHas('papel', fn($q) => $q->where('nome', EPapel::FORNECEDOR->value))->count();
        $totalCategorias = Categoria::count();
        $totalCompras = Compra::count();

        $produtosRecentes = Produto::with('categoria')->latest()->take(5)->get();
        $fornecedoresRecentes = Usuario::whereHas('papel', fn($q) => $q->where('nome', EPapel::FORNECEDOR->value))
            ->latest()->take(5)->get();
        $comprasRecentes = Compra::with('fornecedor')->latest()->take(5)->get();
        $categorias = Categoria::orderBy('nome')->get();

        return view('admin.index', compact(
            'totalProdutos',
            'totalFornecedores',
            'totalCategorias',
            'totalCompras',
            'produtosRecentes',
            'fornecedoresRecentes',
            'comprasRecentes',
            'categorias'
        ));
    }
}
