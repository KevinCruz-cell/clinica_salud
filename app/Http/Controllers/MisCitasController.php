<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class MisCitasController extends Controller
{
    public function __construct()
    {
        // CORS headers
        header("Access-Control-Allow-Origin: http://localhost:8000");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
        header("Access-Control-Allow-Credentials: true");

        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            http_response_code(200);
            exit();
        }
    }

    public function index()
    {
        // Si es petición de vista
        if (!request()->expectsJson() && !request()->is('api/*')) {
            try {
                $paciente = $this->getPacienteActual();
                if (!$paciente) {
                    return view('miscitas', ['citas' => []]);
                }

                $citas = Cita::with([
                    'especialidadMedico.especialidad',
                    'especialidadMedico.medico.persona',
                    'especialidadMedico.medico.consultorio',
                    'horario.hora'
                ])
                    ->where('id_paciente', $paciente->id_paciente)
                    ->orderBy('fecha_cita', 'desc')
                    ->orderBy('hora_cita', 'desc')
                    ->get();

                return view('miscitas', ['citas' => $citas]);

            } catch (\Exception $e) {
                Log::error('Error al obtener citas para vista: ' . $e->getMessage());
                return view('miscitas', ['citas' => []]);
            }
        }

        // Si es petición API
        try {
            $paciente = $this->getPacienteActual();
            if (!$paciente) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró información del paciente'
                ], 401);
            }

            $citas = Cita::with([
                'especialidadMedico.especialidad',
                'especialidadMedico.medico.persona',
                'especialidadMedico.medico.consultorio',
                'horario.hora'
            ])
                ->where('id_paciente', $paciente->id_paciente)
                ->orderBy('fecha_cita', 'desc')
                ->orderBy('hora_cita', 'desc')
                ->get();

            $citasFormateadas = $citas->map(function($cita) {
                $medico = $cita->especialidadMedico->medico;
                $persona = $medico->persona;

                return [
                    'id_cita' => $cita->id_cita,
                    'fecha_cita' => $cita->fecha_cita,
                    'hora_cita' => $cita->hora_cita,
                    'estado' => $cita->estado,
                    'especialidad' => $cita->especialidadMedico->especialidad->descripcion,
                    'medico' => $persona->nombre . ' ' . $persona->apellido_paterno . ' ' . ($persona->apellido_materno ?? ''),
                    'consultorio' => $medico->consultorio ? $medico->consultorio->descripcion : 'No asignado'
                ];
            });

            return response()->json([
                'success' => true,
                'citas' => $citasFormateadas
            ]);

        } catch (\Exception $e) {
            Log::error('Error al obtener citas: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar las citas'
            ], 500);
        }
    }

    public function cancelar(Request $request)
    {
        try {
            Log::info('=== CANCELAR CITA CON PROCEDURE ===');
            Log::info('Datos:', $request->all());

            $request->validate([
                'id_cita' => 'required|exists:citas,id_cita',
                'motivo' => 'nullable|string|max:500'
            ]);

            $paciente = $this->getPacienteActual();
            if (!$paciente) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró información del paciente'
                ], 401);
            }

            //Procedimiento de cancelar cita
            DB::select('CALL CancelarCita(?, ?, ?, ?)', [
                $request->id_cita,
                $paciente->id_paciente,
                $request->motivo ?? 'Cancelada por el usuario desde la web',
                session('user_email') ?? 'usuario_web'
            ]);

            Log::info("Cita {$request->id_cita} cancelada exitosamente con procedure");

            return response()->json([
                'success' => true,
                'message' => 'Cita cancelada exitosamente'
            ]);

        } catch (\Exception $e) {
            Log::error('Error al cancelar cita con procedure: ' . $e->getMessage());

            // Manejar errores específicos del procedure
            $mensajeError = 'Error al cancelar la cita';
            if (strpos($e->getMessage(), 'La cita no existe') !== false) {
                $mensajeError = 'La cita no existe o no pertenece al paciente';
            }

            return response()->json([
                'success' => false,
                'message' => $mensajeError
            ], 500);
        }
    }

    public function editar(Request $request)
    {
        try {
            Log::info('=== EDITAR CITA CON PROCEDURE ===');
            Log::info('Datos:', $request->all());

            $request->validate([
                'id_cita' => 'required|exists:citas,id_cita',
                'fecha' => 'required|date',
                'horario' => 'required|string',
                'motivo' => 'nullable|string|max:500'
            ]);

            $paciente = $this->getPacienteActual();
            if (!$paciente) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró información del paciente'
                ], 401);
            }

            // Convertir horario a formato TIME
            $horarioController = new CitaController();
            $hora24 = $horarioController->extraerHoraInicio($request->horario);

            // Extraer solo la parte de la hora (HH:MM:SS)
            $horaTime = substr($hora24, 0, 8);

            // ✅ USANDO EL PROCEDURE EditarCita
            DB::select('CALL EditarCita(?, ?, ?, ?, ?, ?)', [
                $request->id_cita,
                $paciente->id_paciente,
                $request->fecha,
                $horaTime,
                $request->motivo ?? 'Reagendada por el usuario desde la web',
                session('user_email') ?? 'usuario_web'
            ]);

            Log::info("Cita {$request->id_cita} editada exitosamente con procedure");

            return response()->json([
                'success' => true,
                'message' => 'Cita reagendada exitosamente'
            ]);

        } catch (\Exception $e) {
            Log::error('Error al editar cita con procedure: ' . $e->getMessage());

            // Manejar errores específicos del procedure
            $mensajeError = 'Error al editar la cita';
            if (strpos($e->getMessage(), 'La cita no existe') !== false) {
                $mensajeError = 'La cita no existe o no pertenece al paciente';
            }

            return response()->json([
                'success' => false,
                'message' => $mensajeError
            ], 500);
        }
    }

    private function getPacienteActual()
    {
        if (session('user_id') && session('user_type') === 'paciente') {
            return Paciente::where('id_persona', session('user_id'))->first();
        }
        return null;
    }
}
