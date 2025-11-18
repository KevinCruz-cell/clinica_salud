<?php
namespace App\Http\Controllers;
use App\Models\Especialidad;
use App\Models\Medico;
use App\Models\Consultorio;
use App\Models\Dia;
use App\Models\Hora;
use App\Models\AsignaHora;
use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Persona;
use App\Models\AsignaEspecialidad;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CitaController extends Controller
{
    public function __construct()
    {
        header("Access-Control-Allow-Origin: http://localhost:8000");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
        header("Access-Control-Allow-Credentials: true");

        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            http_response_code(200);
            exit();
        }
    }

    public function create()
    {
        return view('inicio');
    }

    public function getEspecialidades()
    {
        try {
            $especialidades = Especialidad::all();
            return response()->json($especialidades);
        } catch (\Exception $e) {
            return response()->json([], 500);
        }
    }

    public function getMedicosPorEspecialidad($especialidadId)
    {
        try {
            $especialidad = Especialidad::find($especialidadId);
            if (!$especialidad) return response()->json([]);

            $medicos = Medico::whereHas('especialidades', function($query) use ($especialidadId) {
                $query->where('especialidades.id_especialidad', $especialidadId);
            })->with(['persona', 'consultorio'])->get();

            $medicosFormateados = $medicos->map(function($medico) {
                $nombre = $medico->persona->nombre . ' ' . $medico->persona->apellido_paterno . ' ' . ($medico->persona->apellido_materno ?? '');
                $consultorio = $medico->consultorio ? $medico->consultorio->descripcion : 'Sin consultorio';
                return ['id_medico' => $medico->id_medico, 'nombre' => $nombre, 'consultorio' => $consultorio];
            });

            return response()->json($medicosFormateados);
        } catch (\Exception $e) {
            return response()->json([], 500);
        }
    }

    public function getHorariosDisponibles($medicoId, $fecha)
    {
        try {
            $carbonDate = Carbon::parse($fecha);
            $nombreDia = $this->getNombreDiaEspanol($carbonDate->dayOfWeek);
            $dia = Dia::where('dias', $nombreDia)->first();
            if (!$dia) return response()->json([]);

            $horariosAsignados = AsignaHora::with('hora')->where('id_dias', $dia->id_dias)->get();
            $horarios = $horariosAsignados->map(function($asignacion) {
                return $asignacion->hora->horarios;
            });

            return response()->json($horarios);
        } catch (\Exception $e) {
            return response()->json([], 500);
        }
    }

    private function getNombreDiaEspanol($dayOfWeek)
    {
        $dias = [0 => 'Domingo', 1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado'];
        return $dias[$dayOfWeek] ?? 'Desconocido';
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nombre' => 'required|string|max:255',
                'fecha' => 'required|date',
                'especialidad' => 'required|exists:especialidades,id_especialidad',
                'medico' => 'required|exists:medicos,id_medico',
                'horario' => 'required|string'
            ]);

            $paciente = $this->obtenerPacienteActual($request->nombre);
            if (!$paciente) return response()->json(['success' => false, 'message' => 'No se pudo crear paciente'], 400);

            $horarioAsignado = $this->buscarHorarioAsignado($request->fecha, $request->horario);
            if (!$horarioAsignado) return response()->json(['success' => false, 'message' => 'Horario no disponible'], 400);

            $asignacionEspecialidad = AsignaEspecialidad::where('id_medico', $request->medico)->where('id_especialidad', $request->especialidad)->first();
            if (!$asignacionEspecialidad) return response()->json(['success' => false, 'message' => 'Médico sin especialidad'], 400);

            $hora24 = $this->extraerHoraInicio($request->horario);
            $cita = Cita::create([
                'id_paciente' => $paciente->id_paciente,
                'fecha' => $request->fecha . ' ' . $hora24,
                'fecha_cita' => $request->fecha,
                'hora_cita' => $hora24,
                'estado' => 'ACTIVA',
                'id_asigna' => $horarioAsignado->id_asigna,
                'id_asigna_especialidad' => $asignacionEspecialidad->id_asigna_especialidad
            ]);

            session(['cita_id' => $cita->id_cita]);
            return response()->json(['success' => true, 'message' => 'Cita agendada', 'cita_id' => $cita->id_cita, 'redirect_url' => route('pago')]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    private function obtenerPacienteActual($nombre)
    {
        if (session('user_id') && session('user_type') === 'paciente') {
            return Paciente::where('id_persona', session('user_id'))->first();
        }
        $persona = Persona::where('nombre', 'LIKE', "%{$nombre}%")->first();
        if ($persona) return Paciente::where('id_persona', $persona->id_persona)->first();

        $persona = Persona::create(['nombre' => $nombre, 'apellido_paterno' => 'Temp', 'apellido_materno' => 'User', 'fecha_nacimiento' => '2000-01-01', 'telefono' => '0000000000', 'correo' => 'temp@ejemplo.com']);
        return Paciente::create(['id_persona' => $persona->id_persona]);
    }

    private function buscarHorarioAsignado($fecha, $horarioString)
    {
        $carbonDate = Carbon::parse($fecha);
        $nombreDia = $this->getNombreDiaEspanol($carbonDate->dayOfWeek);
        $dia = Dia::where('dias', $nombreDia)->first();
        if (!$dia) return null;

        return AsignaHora::with('hora')->where('id_dias', $dia->id_dias)->whereHas('hora', function($query) use ($horarioString) {
            $query->where('horarios', $horarioString);
        })->first();
    }

    public function extraerHoraInicio($horarioString)
    {
        $partes = explode(' - ', $horarioString);
        $horaCompleta = count($partes) > 0 ? $partes[0] : '09:00 am';
        return $this->convertirHoraA24Horas($horaCompleta);
    }

    private function convertirHoraA24Horas($hora12)
    {
        $hora12 = trim($hora12);
        $esPM = stripos($hora12, 'pm') !== false;
        $esAM = stripos($hora12, 'am') !== false;
        $horaLimpia = trim(str_ireplace(['am', 'pm'], '', $hora12));
        list($horas, $minutos) = explode(':', $horaLimpia);
        $horas = intval($horas);
        $minutos = intval($minutos);
        if ($esPM && $horas < 12) $horas += 12;
        elseif ($esAM && $horas == 12) $horas = 0;
        return sprintf('%02d:%02d:00', $horas, $minutos);
    }

    public function misCitas()
    {
        return view('miscitas');
    }
}
