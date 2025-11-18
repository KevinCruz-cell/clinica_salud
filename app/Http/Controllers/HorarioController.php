<?php
// app/Http/Controllers/HorarioController.php

namespace App\Http\Controllers;

use App\Models\Hora;
use App\Models\Dia;
use App\Models\AsignaHora;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    // Obtener todos los horarios con sus días
    public function index()
    {
        try {
            $horarios = AsignaHora::with(['hora', 'dia'])->get();

            $formattedHorarios = $horarios->map(function($asignacion) {
                return [
                    'id_asigna' => $asignacion->id_asigna,
                    'horario' => $asignacion->hora->horarios,
                    'dia' => $asignacion->dia->dias
                ];
            });

            return response()->json($formattedHorarios);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar horarios: ' . $e->getMessage()
            ], 500);
        }
    }

    // Guardar nuevo horario
    public function store(Request $request)
    {
        $request->validate([
            'horaInicio' => 'required',
            'horaFin' => 'required',
            'diaSemana' => 'required|string'
        ]);

        try {
            // Crear el rango completo
            $horaInicio = $request->horaInicio;
            $horaFin = $request->horaFin;

            // Convertir a formato 12h AM/PM
            $horaInicio12h = $this->convertTimeTo12Hour($horaInicio);
            $horaFin12h = $this->convertTimeTo12Hour($horaFin);

            $rangoHorario = $horaInicio12h . ' - ' . $horaFin12h;

            // Buscar o crear el día
            $dia = Dia::firstOrCreate(['dias' => $request->diaSemana]);

            // Buscar o crear la hora
            $hora = Hora::firstOrCreate(['horarios' => $rangoHorario]);

            // Crear la asignación
            $asignacion = AsignaHora::firstOrCreate([
                'id_dias' => $dia->id_dias,
                'id_horas' => $hora->id_horas
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Horario agregado correctamente',
                'horario' => [
                    'id_asigna' => $asignacion->id_asigna,
                    'horario' => $rangoHorario,
                    'dia' => $dia->dias
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al agregar horario: ' . $e->getMessage()
            ], 500);
        }
    }

    // Eliminar horario
    public function destroy($id)
    {
        try {
            $asignacion = AsignaHora::findOrFail($id);
            $asignacion->delete();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar horario: ' . $e->getMessage()
            ], 500);
        }
    }

    // Convertir tiempo a formato 12h AM/PM
    private function convertTimeTo12Hour($time)
    {
        $timeParts = explode(':', $time);
        $hours = (int)$timeParts[0];
        $minutes = $timeParts[1];

        $period = $hours >= 12 ? 'pm' : 'am';
        $hours12 = $hours % 12;
        if ($hours12 === 0) {
            $hours12 = 12;
        }

        return $hours12 . ':' . $minutes . ' ' . $period;
    }
}
