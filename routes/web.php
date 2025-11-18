<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\ConsultorioController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\AsignacionController;
use App\Http\Controllers\MisCitasController;

// Autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Registro
Route::get('/register', [PersonaController::class, 'create'])->name('register');
Route::post('/register', [PersonaController::class, 'store'])->name('personas.store');

// Citas
Route::get('/inicio', [CitaController::class, 'create'])->name('inicio');
Route::get('/miscitas', [MisCitasController::class, 'index'])->name('mis-citas');

// ✅ RUTAS CORREGIDAS - NOMBRES EXACTOS
Route::post('/mis-citas/cancelar', [MisCitasController::class, 'cancelar'])->name('cita.cancelar');
Route::post('/mis-citas/editar', [MisCitasController::class, 'editar'])->name('cita.editar');

// APIs
Route::get('/api/especialidades', [CitaController::class, 'getEspecialidades']);
Route::get('/api/medicos/{especialidadId}', [CitaController::class, 'getMedicosPorEspecialidad']);
Route::get('/api/horarios-disponibles/{medicoId}/{fecha}', [CitaController::class, 'getHorariosDisponibles']);
Route::post('/agendar-cita', [CitaController::class, 'store'])->name('guardar-cita');
Route::get('/api/mis-citas', [MisCitasController::class, 'index']);

// Pago
Route::get('/pago', [PagoController::class, 'index'])->name('pago');
Route::post('/procesar-pago', [PagoController::class, 'procesarPago'])->name('procesar-pago');

// Admin
Route::get('/admin', function () {
    if (session('user_type') !== 'admin') {
        return redirect()->route('login')->with('error', 'Acceso no autorizado');
    }
    return view('admin');
})->name('admin');

// Médico
Route::get('/medico', function() {
    $user_id = session('user_id');
    $medico = \App\Models\Medico::where('id_persona', $user_id)->first();
    if (!$medico) {
        return view('medico', ['citas' => collect()]);
    }

    $citas = \App\Models\Cita::with([
        'paciente.persona',
        'especialidadMedico.especialidad',
        'especialidadMedico.medico.consultorio',
        'horario.hora'
    ])
        ->whereHas('especialidadMedico', function($query) use ($medico) {
            $query->where('id_medico', $medico->id_medico);
        })
        ->get();

    return view('medico', compact('citas'));
})->name('medico');

// Otras rutas
Route::get('/humo', function () {
    return view('humo');
});

Route::get('/consultorios', [ConsultorioController::class, 'index']);
Route::post('/consultorios', [ConsultorioController::class, 'store']);
Route::delete('/consultorios/{id}', [ConsultorioController::class, 'destroy']);

Route::get('/horarios', [HorarioController::class, 'index']);
Route::post('/horarios', [HorarioController::class, 'store']);
Route::delete('/horarios/{id}', [HorarioController::class, 'destroy']);

Route::get('/medicos', [MedicoController::class, 'index']);
Route::delete('/medicos/{id}', [MedicoController::class, 'destroy']);

Route::get('/pacientes', [PacienteController::class, 'index']);
Route::delete('/pacientes/{id}', [PacienteController::class, 'destroy']);

Route::get('/asignaciones', [AsignacionController::class, 'index']);
Route::get('/asignaciones/medicos-disponibles', [AsignacionController::class, 'medicosDisponibles']);
Route::post('/asignaciones', [AsignacionController::class, 'store']);
Route::delete('/asignaciones/{id}', [AsignacionController::class, 'destroy']);
