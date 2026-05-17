<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\PacienteController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ── Autenticação ────────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── Raiz ────────────────────────────────────────────────────────
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// ── Área autenticada ─────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ── Consultas (médico) ───────────────────────────────────────
    Route::middleware('perfil:medico')->group(function () {
        Route::get('/consultas', [ConsultaController::class, 'index'])->name('consultas.index');
        Route::get('/consultas/create', [ConsultaController::class, 'create'])->name('consultas.create');
        Route::post('/consultas/buscar-paciente', [ConsultaController::class, 'buscarPaciente'])->name('consultas.buscarPaciente');
        Route::post('/consultas', [ConsultaController::class, 'store'])->name('consultas.store');
        Route::get('/consultas/{id}', [ConsultaController::class, 'show'])->name('consultas.show');
    });

    // ── Cadastros de apoio (atendente)
    Route::middleware('perfil:atendente')->group(function () {
        Route::resource('pacientes', PacienteController::class);
        Route::resource('medicos', MedicoController::class);
    });

    // ── Funcionários (admin) — stubs para próximas etapas
    Route::middleware('perfil:admin')->group(function () {
        Route::get('/funcionarios', fn () => redirect()->route('dashboard')->with('info', 'Módulo Funcionários em desenvolvimento.'))->name('funcionarios.index');
    });
});
