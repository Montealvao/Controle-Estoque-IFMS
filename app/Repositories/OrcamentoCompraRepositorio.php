<?php

namespace App\Repositories;

use App\Models\OrcamentoCompra;
use Illuminate\Database\Eloquent\Collection;

class OrcamentoCompraRepositorio
{
    public function todos(): Collection
    {
        return OrcamentoCompra::with(['fornecedor', 'itens.produto'])->latest('data')->get();
    }

    public function doFornecedor(int $fornecedorId): Collection
    {
        return OrcamentoCompra::with(['fornecedor', 'itens.produto'])
            ->where('fornecedor_id', $fornecedorId)
            ->latest('data')
            ->get();
    }

    public function comItens(int $id): OrcamentoCompra
    {
        return OrcamentoCompra::with(['fornecedor', 'itens.produto', 'compra'])->findOrFail($id);
    }
}
