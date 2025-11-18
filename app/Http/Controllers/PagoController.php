<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Persona;
use App\Models\Medico;
use App\Models\Especialidad;
use App\Models\Consultorio;
use App\Models\AsignaEspecialidad;
use App\Models\AsignaHora;
use App\Models\Hora;
use App\Models\Pago;
use App\Models\MetodoPago;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PagoController extends Controller
{
    public function index()
    {
        try {
            \Log::info("=== PAGOCONTROLLER INDEX ===");

            // Obtener el ID de la cita desde la sesión
            $citaId = session('cita_id');
            \Log::info("Cita ID desde sesión: " . $citaId);

            if (!$citaId) {
                \Log::warning("No hay cita_id en sesión");
                return redirect()->route('inicio')
                    ->with('error', 'No hay una cita activa. Por favor, agenda una cita primero.');
            }

            // Cargar la cita
            $cita = Cita::find($citaId);
            \Log::info("Cita encontrada: " . ($cita ? 'SÍ' : 'NO'));

            if (!$cita) {
                return redirect()->route('inicio')
                    ->with('error', 'No se encontró la cita. Por favor, agenda una nueva cita.');
            }

            // Cargar datos manualmente
            $datosCita = $this->cargarDatosCitaManual($cita);
            \Log::info("Datos cita preparados:", $datosCita);

            return view('pago', compact('datosCita'));

        } catch (\Exception $e) {
            \Log::error('Error en PagoController index: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile() . ' Line: ' . $e->getLine());
            return redirect()->route('inicio')
                ->with('error', 'Error al cargar los datos de pago: ' . $e->getMessage());
        }
    }

    // **MÉTODO PARA PROCESAR PAGO**
    public function procesarPago(Request $request)
    {
        try {
            \Log::info("=== PROCESAR PAGO INICIADO ===");
            \Log::info("Datos recibidos:", $request->all());

            $request->validate([
                'cita_id' => 'required|exists:citas,id_cita',
                'metodo-pago' => 'required|in:efectivo,transferencia'
            ]);

            // Verificar que la cita existe
            $cita = Cita::find($request->cita_id);
            if (!$cita) {
                \Log::error("Cita no encontrada: " . $request->cita_id);
                return response()->json([
                    'success' => false,
                    'message' => 'La cita no existe'
                ], 404);
            }

            // **BUSCAR O CREAR MÉTODO DE PAGO**
            $metodoPago = $this->obtenerMetodoPago($request->input('metodo-pago'));

            // **CREAR REGISTRO DE PAGO**
            $pago = Pago::create([
                'id_cita' => $cita->id_cita,
                'id_metodo_pago' => $metodoPago->id_metodo_pago,
                'monto' => 500.00, // Monto fijo por ahora
                'fecha_pago' => now()
            ]);

            \Log::info("Pago creado exitosamente - ID: " . $pago->id_pago . " para cita: " . $cita->id_cita);

            // Limpiar la sesión de cita
            session()->forget('cita_id');

            return response()->json([
                'success' => true,
                'message' => '¡Pago procesado exitosamente! Tu cita ha sido confirmada.',
                'redirect_url' => url('/inicio')
            ]);

        } catch (\Exception $e) {
            \Log::error('Error al procesar pago: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile() . ' Line: ' . $e->getLine());
            \Log::error('Trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Error al procesar el pago: ' . $e->getMessage()
            ], 500);
        }
    }

    private function obtenerMetodoPago($metodo)
    {
        // Buscar el método de pago en la base de datos
        $metodoPago = MetodoPago::where('metodo', $metodo)->first();

        if (!$metodoPago) {
            // Si no existe, crear uno temporal
            \Log::warning("Método de pago no encontrado, creando temporal: " . $metodo);
            $metodoPago = MetodoPago::create([
                'metodo' => $metodo
            ]);
        }

        return $metodoPago;
    }

    private function cargarDatosCitaManual($cita)
    {
        // **CARGAR PACIENTE Y PERSONA**
        $paciente = Paciente::find($cita->id_paciente);
        $personaPaciente = $paciente ? Persona::find($paciente->id_persona) : null;

        // **CARGAR ASIGNACIÓN DE ESPECIALIDAD Y MÉDICO**
        $asignacionEspecialidad = AsignaEspecialidad::find($cita->id_asigna_especialidad);
        $medico = $asignacionEspecialidad ? Medico::find($asignacionEspecialidad->id_medico) : null;
        $personaMedico = $medico ? Persona::find($medico->id_persona) : null;
        $especialidad = $asignacionEspecialidad ? Especialidad::find($asignacionEspecialidad->id_especialidad) : null;
        $consultorio = $medico ? Consultorio::find($medico->id_consultorio) : null;

        // **CARGAR HORARIO**
        $asignacionHorario = AsignaHora::find($cita->id_asigna);
        $hora = $asignacionHorario ? Hora::find($asignacionHorario->id_horas) : null;

        return [
            'nombre_paciente' => $personaPaciente ?
                $personaPaciente->nombre . ' ' .
                $personaPaciente->apellido_paterno . ' ' .
                ($personaPaciente->apellido_materno ?? '') : 'No disponible',

            'fecha_hora' => $this->formatearFechaHora($cita->fecha),

            'medico' => $personaMedico ?
                $personaMedico->nombre . ' ' .
                $personaMedico->apellido_paterno . ' ' .
                ($personaMedico->apellido_materno ?? '') : 'No disponible',

            'especialidad' => $especialidad ? $especialidad->descripcion : 'No disponible',
            'consultorio' => $consultorio ? $consultorio->descripcion : 'Por asignar',
            'horario' => $hora ? $hora->horarios : 'Horario no disponible',
            'cita_id' => $cita->id_cita
        ];
    }

    private function formatearFechaHora($fechaHora)
    {
        try {
            $fecha = Carbon::parse($fechaHora);
            return [
                'completa' => $fecha->format('d \\d\\e F, Y - h:i A'),
                'fecha' => $fecha->format('d \\d\\e F, Y'),
                'hora' => $fecha->format('h:i A')
            ];
        } catch (\Exception $e) {
            return [
                'completa' => 'Fecha no disponible',
                'fecha' => 'Fecha no disponible',
                'hora' => 'Hora no disponible'
            ];
        }
    }
}
