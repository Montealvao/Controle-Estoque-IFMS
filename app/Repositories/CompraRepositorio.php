<?php

namespace App\Repositories;

use App\Models\Compra;
use Illuminate\Pagination\LengthAwarePaginator;


class CompraRepositorio
{
    public function todas(): LengthAwarePaginator
    {
        return Compra::with(['fornecedor', 'formaPagamento', 'itens.produto'])->latest('data')->paginate(10);
    }

    public function comItens(int $id): Compra
    {
        return Compra::with(['fornecedor', 'formaPagamento', 'itens.produto', 'contasPagar'])->findOrFail($id);
    }
}
