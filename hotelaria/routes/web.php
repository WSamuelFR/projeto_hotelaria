<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\CadastroController;

Route::post('/cadastrar-cliente', [CadastroController::class, 'store']);

use App\Http\Controllers\LoginController;

// Rota da tela inicial (Login)
Route::get('/', [LoginController::class, 'index'])->name('login');

// Rota que processa o formulário de login
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

// Rota de logout
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

use App\Http\Controllers\LobbyController;

// Rota para ver o Lobby (Painel Principal)
Route::get('/lobby', [LobbyController::class, 'index'])->name('lobby');

// Rota para o seu lobby.js buscar atualizações automáticas
Route::get('/api/quartos/status', [LobbyController::class, 'getQuartosStatus']);

// Rota para alimentar o JS do Lobby com todos os dados (JSON)
Route::get('/api/lobby/dados', [LobbyController::class, 'getLobbyData']);

use App\Http\Controllers\QuartoController;

// Tela de gerenciamento de quartos
Route::get('/quartos', [QuartoController::class, 'index'])->name('quartos.index');

// Criar novo quarto
Route::post('/quartos/store', [QuartoController::class, 'store'])->name('quartos.store');

// Pegar dados para edição (API)
Route::get('/quartos/{id}/edit', [QuartoController::class, 'edit'])->name('quartos.edit');

// Salvar edição
Route::put('/quartos/{id}', [QuartoController::class, 'update'])->name('quartos.update');

use App\Http\Controllers\ReservaController;

Route::get('/reservas', [ReservaController::class, 'index'])->name('reservas.index');
Route::post('/reservas/store', [ReservaController::class, 'store'])->name('reservas.store');
Route::delete('/reservas/{id}', [ReservaController::class, 'destroy'])->name('reservas.cancel');

use App\Http\Controllers\HospedagemController;

// Rotas de Operação
Route::post('/hospedagem/checkin', [HospedagemController::class, 'store'])->name('hospedagem.checkin');
Route::post('/hospedagem/{id}/consumo', [HospedagemController::class, 'adicionarConsumo']);
Route::post('/hospedagem/{id}/checkout', [HospedagemController::class, 'checkout'])->name('hospedagem.checkout');

use App\Http\Controllers\ProdutoController;

Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');
Route::post('/produtos', [ProdutoController::class, 'store'])->name('produtos.store');

use App\Http\Controllers\ZeladoriaController;

Route::get('/zeladoria', [ZeladoriaController::class, 'index'])->name('zeladoria.index');
Route::post('/zeladoria/{id}/limpar', [ZeladoriaController::class, 'marcarComoLimpo']);

use App\Http\Controllers\RelatorioController;

// Tela principal de relatórios
Route::get('/relatorios', [RelatorioController::class, 'index'])->name('relatorios.index');

// Rota para processar os filtros via AJAX (relatorios.js)
Route::post('/relatorios/gerar', [RelatorioController::class, 'gerar'])->name('relatorios.gerar');

// Rota para baixar o PDF
Route::get('/relatorios/pdf', [RelatorioController::class, 'exportarPdf'])->name('relatorios.pdf');