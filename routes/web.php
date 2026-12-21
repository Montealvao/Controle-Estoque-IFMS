<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CompraDiretaController;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\PainelController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\ContaPagarController;
use App\Http\Controllers\ContaReceberController;
use App\Http\Controllers\FormaPagamentoController;
use App\Http\Controllers\OrcamentoCompraController;
use App\Http\Controllers\VendaController;

/* ============================================================
   Autenticação
   ============================================================ */
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/cadastro', [UsuarioController::class, 'create'])->name('usuario.criar');
Route::post('/cadastro', [UsuarioController::class, 'store'])->name('usuario.gravar');

Route::middleware(['auth'])
    ->prefix('auth')
    ->name('auth.')
    ->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });

/* ============================================================
   Rotas Públicas
   ============================================================ */
Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');
// Nova: detalhe público do produto, usado pelo botão "Comprar" do cliente.
Route::get('/produtos/{id}', [ProdutoController::class, 'show'])->name('produtos.show');


/* ============================================================
   Área do Administrador
   ============================================================ */
Route::middleware(['auth', 'perfil:administrador'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [PainelController::class, 'admin'])->name('dashboard');

        Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');

        Route::get('/fornecedores', [FornecedorController::class, 'index'])->name('fornecedores.index');

        Route::get('/usuario/editar/{id}', [UsuarioController::class, 'edit'])->name('usuario.editar');
        Route::put('/usuario/{id}', [UsuarioController::class, 'update'])->name('usuario.atualizar');
        Route::delete('/usuario/{id}', [UsuarioController::class, 'destroy'])->name('usuario.excluir');

        Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
        Route::get('/categoria/novo', [CategoriaController::class, 'create'])->name('categoria.criar');
        Route::post('/categoria', [CategoriaController::class, 'store'])->name('categoria.gravar');
        Route::get('/categoria/editar/{id}', [CategoriaController::class, 'edit'])->name('categoria.editar');
        Route::put('/categoria/{id}', [CategoriaController::class, 'update'])->name('categorias.atualizar');
        Route::delete('/categoria/{id}', [CategoriaController::class, 'destroy'])->name('categorias.excluir');

        Route::get('/formas-pagamento', [FormaPagamentoController::class, 'index'])->name('formas-pagamento.index');
        Route::get('/formas-pagamento/novo', [FormaPagamentoController::class, 'create'])->name('formas-pagamento.criar');
        Route::post('/formas-pagamento', [FormaPagamentoController::class, 'store'])->name('formas-pagamento.gravar');
        Route::get('/formas-pagamento/editar/{id}', [FormaPagamentoController::class, 'edit'])->name('formas-pagamento.editar');
        Route::put('/formas-pagamento/{id}', [FormaPagamentoController::class, 'update'])->name('formas-pagamento.atualizar');
        Route::delete('/formas-pagamento/{id}', [FormaPagamentoController::class, 'destroy'])->name('formas-pagamento.excluir');

        Route::get('/orcamentos', [OrcamentoCompraController::class, 'index'])->name('orcamentos.index');
        Route::get('/orcamentos/novo', [OrcamentoCompraController::class, 'create'])->name('orcamentos.criar');
        Route::post('/orcamentos', [OrcamentoCompraController::class, 'store'])->name('orcamentos.gravar');
        Route::get('/orcamentos/{id}', [OrcamentoCompraController::class, 'show'])->name('orcamentos.show');
        Route::post('/orcamentos/{id}/aprovar', [OrcamentoCompraController::class, 'aprovar'])->name('orcamentos.aprovar');
        Route::post('/orcamentos/{id}/recusar', [OrcamentoCompraController::class, 'recusar'])->name('orcamentos.recusar');

        Route::get('/compras', [CompraController::class, 'index'])->name('compras.index');
        Route::get('/compras/novo', [CompraController::class, 'create'])->name('compras.criar');
        Route::post('/compras', [CompraController::class, 'store'])->name('compras.gravar');
        Route::get('/compras/{id}', [CompraController::class, 'show'])->name('compras.show');

        Route::get('/contas-pagar', [ContaPagarController::class, 'index'])->name('contas-pagar.index');
        Route::get('/contas-pagar/novo', [ContaPagarController::class, 'create'])->name('contas-pagar.criar');
        Route::post('/contas-pagar', [ContaPagarController::class, 'store'])->name('contas-pagar.gravar');
        Route::post('/contas-pagar/{id}/pagar', [ContaPagarController::class, 'pagar'])->name('contas-pagar.pagar');

        Route::get('/vendas', [VendaController::class, 'index'])->name('vendas.index');
        Route::get('/vendas/{id}', [VendaController::class, 'show'])->name('vendas.show');
        Route::post('/vendas/{id}/aprovar', [VendaController::class, 'aprovar'])->name('vendas.aprovar');
        Route::post('/vendas/{id}/recusar', [VendaController::class, 'recusar'])->name('vendas.recusar');

        Route::get('/contas-receber', [ContaReceberController::class, 'index'])->name('contas-receber.index');
        Route::get('/contas-receber/novo', [ContaReceberController::class, 'create'])->name('contas-receber.criar');
        Route::post('/contas-receber', [ContaReceberController::class, 'store'])->name('contas-receber.gravar');
        Route::post('/contas-receber/{id}/receber', [ContaReceberController::class, 'receber'])->name('contas-receber.receber');
    });


/* ============================================================
   Área do Cliente
   ============================================================ */
Route::middleware(['auth', 'perfil:cliente'])
    ->prefix('cliente')
    ->name('cliente.')
    ->group(function () {
        // Nova: compra direta (tela de conferência + confirmação), usada pelo botão
        // "Comprar" do catálogo. Só debita a quantidade do estoque do produto.
        Route::get('/produtos/{produto}/comprar', [CompraDiretaController::class, 'create'])->name('comprar.novo');
        Route::post('/produtos/{produto}/comprar', [CompraDiretaController::class, 'store'])->name('comprar.gravar');

        // Orçamento de venda: mantido ativo neste arquivo (você o restaurou aqui),
        // mas sem link no menu por ora, a seu pedido anterior.
        Route::get('/vendas', [VendaController::class, 'indexCliente'])->name('vendas.index');
        Route::get('/vendas/novo', [VendaController::class, 'create'])->name('vendas.criar');
        Route::post('/vendas', [VendaController::class, 'store'])->name('vendas.gravar');
        Route::get('/vendas/{id}', [VendaController::class, 'show'])->name('vendas.show');
    });

/* ============================================================
   Área do Fornecedor
   ============================================================ */
Route::middleware(['auth', 'perfil:fornecedor'])
    ->prefix('fornecedor')
    ->name('fornecedor.')
    ->group(function () {
        Route::get('/produto/novo', [ProdutoController::class, 'create'])->name('produto.novo');
        Route::post('/produto/gravar', [ProdutoController::class, 'store'])->name('produto.gravar');
        Route::get('/produto/editar/{id}', [ProdutoController::class, 'edit'])->name('produto.editar');
        Route::put('/produto/{id}', [ProdutoController::class, 'update'])->name('produto.atualizar');
        Route::delete('/produto/{id}', [ProdutoController::class, 'destroy'])->name('produto.excluir');

        Route::get('/orcamentos', [OrcamentoCompraController::class, 'indexFornecedor'])->name('orcamentos.index');
        Route::get('/orcamentos/{id}', [OrcamentoCompraController::class, 'responderForm'])->name('orcamentos.show');
        Route::put('/orcamentos/{id}', [OrcamentoCompraController::class, 'responder'])->name('orcamentos.responder');
    });