<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormaPagamento extends Model
{
    use HasFactory;

    protected $table = 'formas_pagamento';

    protected $fillable = ['descricao', 'numero_parcelas'];

    public function itens()
    {
        return $this->hasMany(ItemFormaPagamento::class)->orderBy('dia');
    }
}
