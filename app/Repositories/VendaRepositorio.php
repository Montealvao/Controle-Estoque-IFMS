<?php

namespace App\Repositories;

use App\Models\Venda;
use Illuminate\Database\Eloquent\Collection;

class VendaRepositorio
{
    public function todas(): Collection
    {
        return Venda::with(['cliente', 'formaPagamento', 'itens.produto'])->latest('data')->paginate(10);
    }

    public function doCliente(int $clienteId): Collection
    {
        return Venda::with(['cliente', 'formaPagamento', 'itens.produto'])
            ->where('cliente_id', $clienteId)
            ->latest('data')
            ->paginate(10);
    }

    public function comItens(int $id): Venda
    {
        return Venda::with(['cliente', 'formaPagamento', 'itens.produto', 'contasReceber'])->findOrFail($id);
    }
}
