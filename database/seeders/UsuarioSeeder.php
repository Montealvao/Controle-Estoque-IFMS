<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Usuario::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nome' => 'Administrador',
                'documento' => '12345678911',
                'senha' => Hash::make('123456'),
                'endereco' => 'Rua teste',
                'telefone' => '123456',
                'perfil' => 'administrador'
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
                'perfil' => 'cliente'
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
                'perfil' => 'fornecedor'
            ]
        );
    }
}