<?php

use App\Http\Controllers\AuthController;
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

    // Consultas (médico)
    // Route::get('/consultas/create',          [ConsultaController::class, 'create'])->name('consultas.create')->middleware('perfil:medico');
    // Route::post('/consultas/buscar-paciente', [ConsultaController::class, 'buscarPaciente'])->name('consultas.buscarPaciente')->middleware('perfil:medico');
    // Route::post('/consultas',                [ConsultaController::class, 'store'])->name('consultas.store')->middleware('perfil:medico');
    // Route::get('/consultas/{id}',            [ConsultaController::class, 'show'])->name('consultas.show')->middleware('perfil:medico');
    // Route::get('/consultas',                 [ConsultaController::class, 'index'])->name('consultas.index')->middleware('perfil:medico');

    // Pacientes (atendente + admin)
    // Route::resource('pacientes', PacienteController::class)->middleware('perfil:atendente,admin');

    // Médicos (atendente + admin)
    // Route::resource('medicos', MedicoController::class)->middleware('perfil:atendente,admin');

    // Funcionários (admin)
    // Route::resource('funcionarios', FuncionarioController::class)->middleware('perfil:admin');
});
