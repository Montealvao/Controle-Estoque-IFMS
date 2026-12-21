<?php

namespace App\Repositories;

use App\Models\ContaReceber;
use Illuminate\Pagination\LengthAwarePaginator;

class ContaReceberRepositorio
{
    public function todas(): LengthAwarePaginator
    {
        return ContaReceber::with(['cliente', 'venda'])->orderBy('data_vencimento')->paginate(10);
    }
}
