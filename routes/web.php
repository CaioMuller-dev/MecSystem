<?php

use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\MovimentacaoCaixaController;
use App\Http\Controllers\MovimentacaoEstoqueController;
use App\Http\Controllers\OrdemServicoController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\VeiculoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::resource('agendamentos', AgendamentoController::class)->except('show');
    Route::resource('categorias', CategoriaController::class)->except('show');
    Route::resource('clientes', ClienteController::class)->except('show');
    Route::resource('funcionarios', FuncionarioController::class)->except('show');
    Route::resource('produtos', ProdutoController::class)->except('show');
    Route::post('produtos/{produto}/entradas', [ProdutoController::class, 'addStock'])->name('produtos.add-stock');
    Route::resource('servicos', ServicoController::class)->except('show');
    Route::resource('veiculos', VeiculoController::class)->except('show');

    Route::resource('ordens-servico', OrdemServicoController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->parameters(['ordens-servico' => 'ordemServico']);
    Route::post('ordens-servico/{ordemServico}/produtos', [OrdemServicoController::class, 'addProduct'])->name('ordens-servico.add-product');
    Route::post('ordens-servico/{ordemServico}/servicos', [OrdemServicoController::class, 'addService'])->name('ordens-servico.add-service');
    Route::delete('ordens-servico/{ordemServico}/produtos/{item}', [OrdemServicoController::class, 'removeProduct'])->name('ordens-servico.remove-product');
    Route::delete('ordens-servico/{ordemServico}/servicos/{item}', [OrdemServicoController::class, 'removeService'])->name('ordens-servico.remove-service');
    Route::post('ordens-servico/{ordemServico}/iniciar', [OrdemServicoController::class, 'start'])->name('ordens-servico.start');
    Route::post('ordens-servico/{ordemServico}/concluir', [OrdemServicoController::class, 'complete'])->name('ordens-servico.complete');
    Route::post('ordens-servico/{ordemServico}/cancelar', [OrdemServicoController::class, 'cancel'])->name('ordens-servico.cancel');
    Route::post('ordens-servico/{ordemServico}/pagamentos', [OrdemServicoController::class, 'addPayment'])->name('ordens-servico.add-payment');

    Route::get('movimentacoes-estoque', [MovimentacaoEstoqueController::class, 'index'])->name('movimentacoes-estoque.index');
    Route::get('caixa', [MovimentacaoCaixaController::class, 'index'])->name('caixa.index');
    Route::post('caixa/despesas', [MovimentacaoCaixaController::class, 'storeExpense'])->name('caixa.expenses.store');
});

require __DIR__.'/settings.php';
