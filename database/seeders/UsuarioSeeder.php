<?php

namespace Database\Seeders;

use App\Enums\EPapel;
use App\Models\Papel;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminPapel = Papel::where('nome', EPapel::ADMINISTRADOR->value)->firstOrFail();
        $clientePapel = Papel::where('nome', EPapel::CLIENTE->value)->firstOrFail();
        $fornecedorPapel = Papel::where('nome', EPapel::FORNECEDOR->value)->firstOrFail();

        Usuario::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nome' => 'Administrador',
                'documento' => '12345678911',
                'senha' => Hash::make('123456'),
                'endereco' => 'Rua teste',
                'telefone' => '123456',
                'papel_id' => $adminPapel->id
            ]
        );

        Usuario::updateOrCreate(
            ['email' => 'cliente@gmail.com'],
            [
                'nome' => 'Cliente',
                'documento' => '11987654321',
                'senha' => Hash::make('123456'),
                'endereco' => 'Rua teste',
                'telefone' => '123456',
                'papel_id' => $clientePapel->id
            ]
        );

        Usuario::updateOrCreate(
            ['email' => 'fornecedor@gmail.com'],
            [
                'nome' => 'Fornecedor',
                'documento' => '45678901234',
                'senha' => Hash::make('123456'),
                'endereco' => 'Rua teste',
                'telefone' => '123456',
                'papel_id' => $fornecedorPapel->id
            ]
        );
    }
}