<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

/* ============================================================
   Autenticação
   ============================================================ */
Route::get('/', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::get('/cadastro', [UsuarioController::class, 'create'])
    ->name('usuario.criar');

Route::post('/cadastro', [UsuarioController::class, 'store'])
    ->name('usuario.gravar');

Route::middleware(['auth'])
    ->prefix('auth')
    ->name('auth.')
    ->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');
    });

/* ============================================================
   Rotas Públicas
   ============================================================ */
Route::get('/produtos', [ProdutoController::class, 'index'])
    ->name('produtos.index');


/* ============================================================
   Área do Administrador
   ============================================================ */
Route::middleware(['auth', 'perfil:administrador'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/clientes', [ClienteController::class, 'index'])
            ->name('clientes.index');

        Route::get('/fornecedores', [FornecedorController::class, 'index'])
            ->name('fornecedores.index');

        Route::get('/usuario/editar/{id}', [UsuarioController::class, 'edit'])
            ->name('usuario.editar');

        Route::put('/usuario/{id}', [UsuarioController::class, 'update'])
            ->name('usuario.atualizar');

        Route::delete('/usuario/{id}', [UsuarioController::class, 'destroy'])
            ->name('usuario.excluir');

        Route::get('/categorias', [CategoriaController::class, 'index'])
            ->name('categorias.index');

        Route::get('/categoria/novo', [CategoriaController::class, 'create'])
            ->name('categoria.criar');

        Route::post('/categoria', [CategoriaController::class, 'store'])
            ->name('categoria.gravar');

        Route::get('/categoria/editar/{id}', [CategoriaController::class, 'edit'])
            ->name('categoria.editar');

        Route::put('/categoria/{id}', [CategoriaController::class, 'update'])
            ->name('categorias.atualizar');

        Route::delete('/categoria/{id}', [CategoriaController::class, 'destroy'])
            ->name('categorias.excluir');
    });

/* ============================================================
   Área do Cliente
   ============================================================ */
Route::middleware(['auth', 'perfil:cliente'])
    ->prefix('cliente')
    ->name('cliente.')
    ->group(function () {
        //
    });

/* ============================================================
   Área do Fornecedor
   ============================================================ */
Route::middleware(['auth', 'perfil:fornecedor'])
    ->prefix('fornecedor')
    ->name('fornecedor.')
    ->group(function () {
        Route::get('/produto/novo', [ProdutoController::class, 'create'])
            ->name('produto.novo');

        Route::post('/produto/gravar', [ProdutoController::class, 'store'])
            ->name('produto.gravar');

        Route::get('/produto/editar/{id}', [ProdutoController::class, 'edit'])
            ->name('produto.editar');

        Route::put('/produto/{id}', [ProdutoController::class, 'update'])
            ->name('produto.atualizar');

        Route::delete('/produto/{id}', [ProdutoController::class, 'destroy'])
            ->name('produto.excluir');
    });
