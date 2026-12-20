<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Papel extends Model
{
    protected $table = 'papel';

    protected $fillable = [
        'nome',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
}
