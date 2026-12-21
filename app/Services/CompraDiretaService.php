<?php

namespace App\Services;

use App\Models\Produto;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CompraDiretaService
{
    // Sem automação de nota fiscal/contas a pagar ainda: apenas debita a
    // quantidade comprada do estoque do produto, de forma segura contra concorrência.
    public function registrar(int $produtoId, int $quantidade): Produto
    {
        return DB::transaction(function () use ($produtoId, $quantidade) {
            $produto = Produto::lockForUpdate()->findOrFail($produtoId);

            if ($quantidade > $produto->qtde_estoque) {
                throw ValidationException::withMessages([
                    'quantidade' => 'Quantidade maior que o estoque disponível ('.$produto->qtde_estoque.' un).',
                ]);
            }

            $produto->decrement('qtde_estoque', $quantidade);

            return $produto->fresh();
        });
    }
}
