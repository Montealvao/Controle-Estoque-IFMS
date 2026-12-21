<?php

namespace App\Services;

use App\Models\Compra;
use Illuminate\Support\Facades\DB;

class CompraService
{
    public function create(array $dados): Compra
    {
        return DB::transaction(function () use ($dados) {
            $valorTotal = 0;
            foreach ($dados['itens'] as $item) {
                $valorTotal += $item['quantidade'] * $item['valor_unitario'];
            }

            $compra = Compra::create([
                'documento' => $dados['documento'],
                'fornecedor_id' => $dados['fornecedor_id'],
                'forma_pagamento_id' => $dados['forma_pagamento_id'],
                'orcamento_compra_id' => $dados['orcamento_compra_id'] ?? null,
                'data' => $dados['data'],
                'valor' => $valorTotal,
            ]);

            foreach ($dados['itens'] as $item) {
                $compra->itens()->create([
                    'produto_id' => $item['produto_id'],
                    'quantidade' => $item['quantidade'],
                    'valor_unitario' => $item['valor_unitario'],
                    'valor_total' => $item['quantidade'] * $item['valor_unitario'],
                ]);
            }

            return $compra;
        });
    }
}
