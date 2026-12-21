<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContaPagar extends Model
{
    use HasFactory;

    protected $table = 'contas_pagar';

    protected $fillable = ['documento', 'fornecedor_id', 'compra_id', 'data_vencimento', 'valor', 'data_pagamento', 'situacao'];

    protected $casts = ['data_vencimento' => 'date', 'data_pagamento' => 'date'];

    public function fornecedor()
    {
        return $this->belongsTo(Usuario::class, 'fornecedor_id');
    }

    public function compra()
    {
        return $this->belongsTo(Compra::class);
    }

    public function getEstadoAttribute(): string
    {
        if ($this->data_pagamento) {
            return 'pago';
        }

        return $this->data_vencimento->isPast() ? 'vencida' : 'em_aberto';
    }
}
