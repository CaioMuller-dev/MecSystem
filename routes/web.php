<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CidadeController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EstadoController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\MovimentacaoCaixaController;
use App\Http\Controllers\MovimentacaoEstoqueController;
use App\Http\Controllers\OrdemServicoController;
use App\Http\Controllers\OsItemProdutoController;
use App\Http\Controllers\OsItemServicoController;
use App\Http\Controllers\PagamentoController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\VeiculoController;

Route::view('/', 'welcome')->name('home');
Route::resource('agendamentos', AgendamentoController::class);
Route::resource('categorias', CategoriaController::class);
Route::resource('cidades', CidadeController::class);
Route::resource('clientes', ClienteController::class);
Route::resource('estados', EstadoController::class);
Route::resource('funcionarios', FuncionarioController::class);
Route::resource('movimentacoes-caixa', MovimentacaoCaixaController::class);
Route::resource('movimentacoes-estoque', MovimentacaoEstoqueController::class);
Route::resource('ordens-servico', OrdemServicoController::class);
Route::resource('os-itens-produto', OsItemProdutoController::class);
Route::resource('os-itens-servico', OsItemServicoController::class);
Route::resource('pagamentos', PagamentoController::class);
Route::resource('produtos', ProdutoController::class);
Route::resource('servicos', ServicoController::class);
Route::resource('veiculos', VeiculoController::class);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
