<?php

namespace App\Services;

use App\Models\ContaPagar;

class ContaPagarService
{
    public function create(array $dados): ContaPagar
    {
        return ContaPagar::create($dados);
    }

    public function registrarPagamento(int $id): ContaPagar
    {
        $conta = ContaPagar::findOrFail($id);
        $conta->update([
            'data_pagamento' => now(),
            'situacao' => 'pago',
        ]);

        return $conta;
    }
}
