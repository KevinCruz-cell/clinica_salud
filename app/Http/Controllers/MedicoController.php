<?php
// app/Http/Controllers/MedicoController.php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\Request;

class MedicoController extends Controller
{
    public function index()
    {
        try {
            // Obtener médicos con sus datos de persona Y ESPECIALIDADES
            $medicos = Medico::with(['persona', 'especialidades'])->get();

            // Debug: ver qué datos estamos obteniendo
            \Log::info('Médicos encontrados: ' . $medicos->count());
            foreach($medicos as $medico) {
                \Log::info('Médico ID: ' . $medico->id_medico . ', Persona: ' . ($medico->persona ? $medico->persona->nombre : 'NULL'));
                \Log::info('Especialidades del médico ' . $medico->id_medico . ': ' . $medico->especialidades->count());
            }

            $medicosFormateados = $medicos->map(function($medico) {
                if (!$medico->persona) {
                    return [
                        'id_medico' => $medico->id_medico,
                        'nombre' => 'Persona no encontrada',
                        'especialidad' => 'Sin especialidad',
                        'telefono' => 'No disponible',
                        'email' => 'No disponible'
                    ];
                }

                // **CAMBIOS AQUÍ: Obtener la especialidad real**
                $especialidad = 'Por asignar';
                if ($medico->especialidades->isNotEmpty()) {
                    $especialidad = $medico->especialidades->first()->descripcion;
                }

                return [
                    'id_medico' => $medico->id_medico,
                    'nombre' => $medico->persona->nombre . ' ' .
                        $medico->persona->apellido_paterno . ' ' .
                        ($medico->persona->apellido_materno ?? ''),
                    'especialidad' => $especialidad, // **AHORA MUESTRA LA ESPECIALIDAD REAL**
                    'telefono' => $medico->persona->telefono ?? 'No registrado',
                    'email' => $medico->persona->correo ?? 'No registrado'
                ];
            });

            return response()->json($medicosFormateados);

        } catch (\Exception $e) {
            \Log::error('Error en MedicoController: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar médicos: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $medico = Medico::findOrFail($id);
            $medico->delete();

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar médico: ' . $e->getMessage()
            ], 500);
        }
    }
}
