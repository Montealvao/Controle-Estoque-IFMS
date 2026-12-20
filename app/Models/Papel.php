<?php

namespace App\Models;

use App\Enums\EPapel;
use Illuminate\Database\Eloquent\Model;

class Papel extends Model
{
    protected $table = 'papel';

    protected $fillable = [
        'nome',
    ];

    protected function casts(): array
    {
        return [
            'nome' => EPapel::class,
        ];
    }

    public function usuario()
    {
        return $this->hasMany(Usuario::class);
    }
}
