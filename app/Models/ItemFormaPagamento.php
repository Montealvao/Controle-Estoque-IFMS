<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemFormaPagamento extends Model
{
    protected $table = 'itens_forma_pagamento';

    protected $fillable = ['forma_pagamento_id', 'porcentagem', 'dia'];

    public function formaPagamento()
    {
        return $this->belongsTo(FormaPagamento::class);
    }
}
