<?php

namespace App\Repositories;

use App\Models\ContaPagar;
use Illuminate\Database\Eloquent\Collection;

class ContaPagarRepositorio
{
    public function todas(): Collection
    {
        return ContaPagar::with(['fornecedor', 'compra'])->orderBy('data_vencimento')->paginate(10);
    }
}
