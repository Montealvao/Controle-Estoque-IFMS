<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContaReceber extends Model
{
    use HasFactory;

    protected $table = 'contas_receber';

    protected $fillable = ['documento', 'cliente_id', 'venda_id', 'data_vencimento', 'valor', 'data_pagamento'];

    protected $casts = ['data_vencimento' => 'date', 'data_pagamento' => 'date'];

    public function cliente()
    {
        return $this->belongsTo(Usuario::class, 'cliente_id');
    }

    public function venda()
    {
        return $this->belongsTo(Venda::class);
    }

    public function getEstadoAttribute(): string
    {
        if ($this->data_pagamento) {
            return 'recebido';
        }

        return $this->data_vencimento->isPast() ? 'vencida' : 'em_aberto';
    }
}
