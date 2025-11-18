<?php
// app/Http/Controllers/PacienteController.php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\Paciente;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    // Obtener todos los pacientes con sus datos
    public function index()
    {
        try {
            // Obtener pacientes con sus datos de persona
            $pacientes = Paciente::with(['persona'])->get();

            $pacientesFormateados = $pacientes->map(function($paciente) {
                return [
                    'id_paciente' => $paciente->id_paciente,
                    'nombre' => $paciente->persona->nombre . ' ' .
                        $paciente->persona->apellido_paterno . ' ' .
                        $paciente->persona->apellido_materno,
                    'fecha_nacimiento' => $paciente->persona->fecha_nacimiento,
                    'telefono' => $paciente->persona->telefono,
                    'email' => $paciente->persona->correo
                ];
            });

            return response()->json($pacientesFormateados);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar pacientes: ' . $e->getMessage()
            ], 500);
        }
    }

    // Eliminar paciente
    public function destroy($id)
    {
        try {
            $paciente = Paciente::findOrFail($id);
            $paciente->delete();

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar paciente: ' . $e->getMessage()
            ], 500);
        }
    }
}
