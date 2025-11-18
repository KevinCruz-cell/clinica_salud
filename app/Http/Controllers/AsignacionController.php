<?php
// app/Http/Controllers/AsignacionController.php

namespace App\Http\Controllers;

use App\Models\Medico;
use App\Models\Consultorio;
use Illuminate\Http\Request;

class AsignacionController extends Controller
{
    // Obtener todas las asignaciones actuales
    public function index()
    {
        try {
            \Log::info('Iniciando carga de asignaciones'); // Agrega esto

            // Obtener médicos que tienen consultorio asignado
            $medicosConConsultorio = Medico::with(['persona', 'consultorio'])
                ->whereNotNull('id_consultorio')
                ->get();

            \Log::info('Médicos encontrados: ' . $medicosConConsultorio->count()); // Agrega esto

            $asignaciones = $medicosConConsultorio->map(function($medico) {
                return [
                    'id_medico' => $medico->id_medico,
                    'medico' => $medico->persona->nombre . ' ' .
                        $medico->persona->apellido_paterno . ' ' .
                        ($medico->persona->apellido_materno ?? ''),
                    'consultorio' => $medico->consultorio ? $medico->consultorio->descripcion : 'Sin asignar',
                    'id_consultorio' => $medico->id_consultorio
                ];
            });

            \Log::info('Asignaciones procesadas correctamente'); // Agrega esto

            return response()->json($asignaciones);

        } catch (\Exception $e) {
            \Log::error('Error en AsignacionController@index: ' . $e->getMessage()); // Agrega esto
            \Log::error('File: ' . $e->getFile() . ' Line: ' . $e->getLine()); // Agrega esto

            return response()->json([
                'success' => false,
                'message' => 'Error al cargar asignaciones: ' . $e->getMessage()
            ], 500);
        }
    }

    // Asignar médico a consultorio
    public function store(Request $request)
    {
        $request->validate([
            'medico_id' => 'required|exists:medicos,id_medico',
            'consultorio_id' => 'required|exists:consultorios,id_consultorio'
        ]);

        try {
            // Buscar el médico
            $medico = Medico::findOrFail($request->medico_id);

            // Verificar si el consultorio ya está asignado a otro médico
            $consultorioOcupado = Medico::where('id_consultorio', $request->consultorio_id)
                ->where('id_medico', '!=', $request->medico_id)
                ->exists();

            if ($consultorioOcupado) {
                return response()->json([
                    'success' => false,
                    'message' => 'Este consultorio ya está asignado a otro médico'
                ], 400);
            }

            // Actualizar el consultorio del médico
            $medico->id_consultorio = $request->consultorio_id;
            $medico->save();

            // Obtener datos actualizados para la respuesta
            $medico->load(['persona', 'consultorio']);

            return response()->json([
                'success' => true,
                'message' => 'Médico asignado al consultorio correctamente',
                'asignacion' => [
                    'id_medico' => $medico->id_medico,
                    'medico' => $medico->persona->nombre . ' ' .
                        $medico->persona->apellido_paterno . ' ' .
                        ($medico->persona->apellido_materno ?? ''),
                    'consultorio' => $medico->consultorio->descripcion,
                    'id_consultorio' => $medico->id_consultorio
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al asignar médico: ' . $e->getMessage()
            ], 500);
        }
    }

    // Eliminar asignación (quitar consultorio del médico)
    public function destroy($id)
    {
        try {
            $medico = Medico::findOrFail($id);
            $medico->id_consultorio = null;
            $medico->save();

            return response()->json([
                'success' => true,
                'message' => 'Asignación eliminada correctamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar asignación: ' . $e->getMessage()
            ], 500);
        }
    }

    // Obtener médicos disponibles para asignación (sin consultorio)
    public function medicosDisponibles()
    {
        try {
            $medicos = Medico::with(['persona'])
                ->whereNull('id_consultorio')
                ->get()
                ->map(function($medico) {
                    return [
                        'id_medico' => $medico->id_medico,
                        'nombre' => $medico->persona->nombre . ' ' .
                            $medico->persona->apellido_paterno . ' ' .
                            ($medico->persona->apellido_materno ?? '')
                    ];
                });

            return response()->json($medicos);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar médicos disponibles: ' . $e->getMessage()
            ], 500);
        }
    }
}
