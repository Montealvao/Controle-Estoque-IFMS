<?php

namespace App\Repositories;

use App\Models\ContaReceber;
use Illuminate\Database\Eloquent\Collection;

class ContaReceberRepositorio
{
    public function todas(): Collection
    {
        return ContaReceber::with(['cliente', 'venda'])->orderBy('data_vencimento')->paginate(10);
    }
}
