<?php

namespace App\Repositories;

use App\Models\ContaPagar;
use Illuminate\Pagination\LengthAwarePaginator;

class ContaPagarRepositorio
{
    public function todas(): LengthAwarePaginator
    {
        return ContaPagar::with(['fornecedor', 'compra'])->orderBy('data_vencimento')->paginate(10);
    }
}
