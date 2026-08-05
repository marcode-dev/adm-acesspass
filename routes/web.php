<?php

use App\Http\Controllers\AcessoPortariaController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\ConfiguracaoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventoAdminController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\ImportacaoController;
use App\Http\Controllers\PortariaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\TurmaController;
use App\Http\Controllers\VisitanteController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    // ... suas rotas existentes ...

    // ADICIONE ESTA ROTA AQUI:
    Route::post('/portaria/validar-acesso', [AcessoPortariaController::class, 'validarERedirecionar'])
        ->name('portaria.validar-acesso');
});

Route::get('/redirecionar-projeto-b', [RedirectController::class, 'redirectToProjectB'])
    ->name('redirect.project-b')
    ->middleware(['auth', 'password.confirm']);
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rota Inicial - Vai direto para a tela de login ao abrir o sistema
Route::get('/', function () {
    return redirect()->route('login');
});

// --- ROTAS PROTEGIDAS (Apenas usuários logados acessam) ---
Route::middleware(['auth'])->group(function () {

    // Dashboard Geral
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // --- SISTEMA DE EVENTOS (SENAI Atena) ---

    // Rota customizada para o Portal de Administração de um evento específico
    Route::get('/eventos/{evento}/admin', [EventoController::class, 'admin'])->name('eventos.admin');
    Route::get('/eventos/{evento}/admin/analytics', [EventoAdminController::class, 'analytics'])->name('eventos.admin.analytics');
    Route::get('/eventos/{evento}/admin/pessoas', [EventoAdminController::class, 'pessoas'])->name('eventos.admin.pessoas');
    Route::post('/eventos/{evento}/admin/pessoas/{visitante}/editar', [EventoAdminController::class, 'updatePessoa'])->name('eventos.admin.pessoas.update');
    Route::post('/eventos/{evento}/admin/pessoas/{visitante}/remover', [EventoAdminController::class, 'destroyPessoa'])->name('eventos.admin.pessoas.destroy');
    Route::get('/eventos/{evento}/admin/configuracoes', [EventoAdminController::class, 'configuracoes'])->name('eventos.admin.configuracoes');
    Route::put('/eventos/{evento}/admin/configuracoes', [EventoAdminController::class, 'atualizarConfiguracoes'])->name('eventos.admin.configuracoes.update');
    Route::get('/eventos/{evento}/admin/importar', [EventoAdminController::class, 'importar'])->name('eventos.admin.importar');

    // Novas rotas da tela de mídia isolada
    Route::get('/eventos/{id}/midia', [EventoController::class, 'midia'])->name('eventos.midia');
    Route::post('/eventos/{id}/midia', [EventoController::class, 'storeMidia'])->name('eventos.storeMidia');

    // Recurso completo de Eventos (index, create, store, show, edit, update, destroy)
    Route::resource('eventos', EventoController::class);

    // Central de importação de visitantes
    Route::get('/importacao', [ImportacaoController::class, 'index'])->name('importacao.index');
    Route::post('/importacao', [ImportacaoController::class, 'importar'])->name('importacao.importar');

    // Turmas e alunos
    Route::resource('turmas', TurmaController::class);
    Route::resource('alunos', AlunoController::class);

    // --- OUTRAS ROTAS DO SISTEMA ---

    // Portaria
    Route::get('/portaria', [PortariaController::class, 'index'])->name('portaria.index');
    Route::post('/visitantes', [PortariaController::class, 'salvarVisitante'])->name('visitantes.store');

    // Dashboard Administrativo
    Route::get('/dashboard-admin', [DashboardController::class, 'index'])->name('dashboard.admin');

    // Visitantes
    Route::get('/visitantes', function () {
        return redirect()->route('dashboard');
    })->name('visitantes.index');

    // Configurações Gerais
    Route::get('/configuracoes', [ConfiguracaoController::class, 'index'])->name('configuracoes.index');

    // --- PERFIL DO USUÁRIO ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

// Arquivo de Autenticação padrão do Laravel (Login, Registro, etc.)
require __DIR__.'/auth.php';
