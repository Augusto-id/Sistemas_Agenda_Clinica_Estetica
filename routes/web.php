<?php

use App\Http\Controllers\Admin\Auth\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\AgendaController as AdminAgendaController;
use App\Http\Controllers\Admin\ClientesController as AdminClientesController;
use App\Http\Controllers\Cliente\Auth\AuthController as ClienteAuthController;
use App\Http\Controllers\Cliente\AgendaController as ClienteAgendaController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// ===== Landing page pública =====
Route::get('/',              fn() => Inertia::render('Public/Home'))->name('home');
Route::get('/sobre',         fn() => Inertia::render('Public/Sobre'))->name('public.sobre');
Route::get('/procedimentos', function () {
    $servicos = \App\Models\Agenda\ProcedimentoConsulta::where('ativo', true)
        ->orderBy('tipo')->orderBy('nome')->get(['id', 'nome', 'tipo', 'duracao_minutos']);
    return Inertia::render('Public/Procedimentos', ['servicos' => $servicos]);
})->name('public.procedimentos');
Route::get('/contato',       fn() => Inertia::render('Public/Contato'))->name('public.contato');
Route::get('/obrigado',      fn() => Inertia::render('Public/Obrigado'))->name('public.obrigado');

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [ClienteAuthController::class, 'login'])->name('login');
    Route::post('/loginSubmit', [ClienteAuthController::class, 'loginSubmit']);
    Route::get('/register', [ClienteAuthController::class, 'register'])->name('register');
    Route::post('/register', [ClienteAuthController::class, 'registerSubmit'])->name('register.submit');
});

Route::post('/logout', [ClienteAuthController::class, 'logout'])->name('logout');

Route::middleware(['auth_cliente'])->group(function () {
    Route::get('/agenda', [ClienteAgendaController::class, 'index'])->name('cliente.agenda');
    Route::get('/agenda/eventos', [ClienteAgendaController::class, 'eventos'])->name('cliente.agenda.eventos');
    Route::post('/agenda/reservar', [ClienteAgendaController::class, 'reservar'])->name('cliente.agenda.reservar');
    Route::get('/meus-agendamentos', [ClienteAgendaController::class, 'meusAgendamentos'])->name('cliente.meus-agendamentos');
    Route::get('/meus-agendamentos/eventos', [ClienteAgendaController::class, 'meusAgendamentosEventos'])->name('cliente.meus-agendamentos.eventos');
    Route::post('/meus-agendamentos/{reservaId}/cancelar', [ClienteAgendaController::class, 'cancelar'])->name('cliente.meus-agendamentos.cancelar');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return Inertia::render('Admin/Welcome');
    })->name('index');

    Route::middleware(['admin_guest'])->group(function () {
        Route::get('/login', [AdminAuthController::class, 'login'])->name('login');
        Route::post('/loginSubmit', [AdminAuthController::class, 'loginSubmit']);
    });

    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth_admin'])->group(function () {
        Route::get('/clientes', [AdminClientesController::class, 'index'])->name('clientes');
        Route::get('/agenda', [AdminAgendaController::class, 'index'])->name('agenda');
        Route::get('/agenda/eventos', [AdminAgendaController::class, 'eventos'])->name('agenda.eventos');
        Route::post('/agenda/slots', [AdminAgendaController::class, 'criarSlots'])->name('agenda.slots');
        Route::post('/agenda/{agendaId}/bloquear', [AdminAgendaController::class, 'bloquear'])->name('agenda.bloquear');
        Route::post('/agenda/{agendaId}/cancelar', [AdminAgendaController::class, 'cancelarHorario'])->name('agenda.cancelar');
        Route::post('/agenda/{agendaId}/liberar', [AdminAgendaController::class, 'liberar'])->name('agenda.liberar');
        Route::post('/reservas', [AdminAgendaController::class, 'reservar'])->name('reservas.criar');
        Route::post('/reservas/{reservaId}/cancelar', [AdminAgendaController::class, 'cancelarReserva'])->name('reservas.cancelar');
    });
});
