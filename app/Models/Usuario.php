<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\EPapel;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'usuario';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nome',
        'documento',
        'email',
        'senha',
        'endereco',
        'telefone',
        'perfil',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'senha',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'senha' => 'hashed',
            'perfil' => EPapel::class,
        ];
    }

    public function getAuthPassword()
    {
        return $this->senha;
    }

    public function categoriasFornecidas()
    {
        return $this->belongsToMany(
            Categoria::class,
            'categoria_fornecedor',
            'fornecedor_id',
            'categoria_id'
        );
    }

    public function papel()
    {
        return $this->hasOne(Papel::class);
    }

    public function scopeBuscar(Builder $query, ?string $busca): Builder
    {
        return $query->when($busca, function ($query, $busca) {
            $query->whereAny(
                ['nome', 'documento', 'email', 'endereco', 'telefone'],
                'ilike',
                "%{$busca}%"
            );
        });
    }
}
