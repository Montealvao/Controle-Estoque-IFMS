<?php

namespace App\Services;

use App\Models\Papel;

class PapelService
{

    public function index(){

    }

    public function create(array $request): Papel
    {
        return Papel::create([
            'nome' => $request['nome'],
        ]);
    }
}
