<?php

namespace App\Services;

use App\Models\ContaReceber;

class ContaReceberService
{
    public function create(array $dados): ContaReceber
    {
        return ContaReceber::create($dados);
    }

    public function registrarRecebimento(int $id): ContaReceber
    {
        $conta = ContaReceber::findOrFail($id);
        $conta->update(['data_pagamento' => now()]);

        return $conta;
    }
}
