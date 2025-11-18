<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\Paciente;
use App\Models\Medico;
use App\Models\Especialidad;
use App\Models\AsignaEspecialidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PersonaController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // Validación para datos personales
        $validated = $request->validate([
            'nombre' => 'required|string|max:80',
            'apellido_paterno' => 'required|string|max:80',
            'apellido_materno' => 'nullable|string|max:80',
            'fecha_nacimiento' => 'required|date',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:150|unique:personas,correo',
            'tipo' => 'required|in:paciente,medico',
            'password' => 'required|min:8|confirmed',
            // Campos específicos de médico
            'cedula' => 'required_if:tipo,medico|nullable|string|max:50',
            'especialidad' => 'required_if:tipo,medico|nullable|string|max:100',
        ]);

        DB::beginTransaction();
        try {
            // 1. Crear la persona
            $persona = Persona::create([
                'nombre' => $validated['nombre'],
                'apellido_paterno' => $validated['apellido_paterno'],
                'apellido_materno' => $validated['apellido_materno'],
                'fecha_nacimiento' => $validated['fecha_nacimiento'],
                'telefono' => $validated['telefono'],
                'correo' => $validated['correo'],
            ]);

            // 2. Crear según el tipo de usuario
            if ($validated['tipo'] === 'paciente') {
                Paciente::create(['id_persona' => $persona->id_persona]);
                $mensaje = '¡Paciente registrado exitosamente! Ahora puedes iniciar sesión';

            } else if ($validated['tipo'] === 'medico') {
                // Para médico, crear registro básico
                $medico = Medico::create([
                    'id_persona' => $persona->id_persona,
                    'id_consultorio' => null,
                ]);

                // **NUEVO: Guardar la especialidad del médico**
                if (!empty($validated['especialidad'])) {
                    // Buscar si ya existe la especialidad, sino crearla
                    $especialidad = Especialidad::firstOrCreate(
                        ['descripcion' => $validated['especialidad']],
                        ['descripcion' => $validated['especialidad']]
                    );

                    // Asignar la especialidad al médico
                    AsignaEspecialidad::create([
                        'id_medico' => $medico->id_medico,
                        'id_especialidad' => $especialidad->id_especialidad
                    ]);
                }

                $mensaje = '¡Médico registrado exitosamente! Ahora puedes iniciar sesión';
            }

            DB::commit();

            // OPCIÓN A: Redirigir al login con mensaje de éxito
            return redirect()->route('login')
                ->with('success', $mensaje);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al registrar: ' . $e->getMessage());
        }
    }
}
