<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\Paciente;
use App\Models\Medico;

class AuthController extends Controller
{
    // Mostrar formulario de login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Procesar el login
    public function login(Request $request)
    {
        // Validación
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // ✅ EXCEPCIÓN PARA ADMIN
        if ($request->email === 'admin@gmail.com' && $request->password === '12345678') {
            session([
                'user_id' => 'admin',
                'user_name' => 'Administrador',
                'user_email' => 'admin@gmail.com',
                'user_type' => 'admin'
            ]);

            return redirect()->route('admin')->with('success', '¡Bienvenido Administrador!');
        }

        // Buscar persona por correo
        $persona = Persona::where('correo', $request->email)->first();

        // Verificar si existe
        if ($persona) {
            // ✅ VERIFICACIÓN DIRECTA Y RÁPIDA - SOLO CAMBIO ESTO
            $esMedico = Medico::where('id_persona', $persona->id_persona)->exists();

            // Determinar tipo de usuario (mantengo tu función pero no la uso para la redirección)
            $userType = $this->getUserType($persona->id_persona);

            // Guardar en sesión
            session([
                'user_id' => $persona->id_persona,
                'user_name' => $persona->nombre . ' ' . $persona->apellido_paterno,
                'user_email' => $persona->correo,
                'user_type' => $userType
            ]);

            // ✅ REDIRECCIÓN ESPECÍFICA PARA MÉDICOS - USANDO VERIFICACIÓN DIRECTA
            if ($esMedico) {
                return redirect('/medico')->with('success', '¡Bienvenido Dr. ' . $persona->nombre . '!');
            }

            // Redirigir a inicio para otros usuarios (pacientes)
            return redirect()->route('inicio')->with('success', '¡Bienvenido ' . $persona->nombre . '!');
        }

        // Si no encuentra el usuario
        return back()->withErrors([
            'email' => 'El correo no existe en nuestros registros.',
        ])->withInput();
    }

    // Determinar tipo de usuario (paciente o médico)
    private function getUserType($personaId)
    {
        // Debug para verificar qué está pasando
        \Log::info("Buscando tipo de usuario para persona ID: " . $personaId);

        $esPaciente = Paciente::where('id_persona', $personaId)->exists();
        $esMedico = Medico::where('id_persona', $personaId)->exists();

        \Log::info("Resultado - Paciente: " . ($esPaciente ? 'Sí' : 'No') . ", Médico: " . ($esMedico ? 'Sí' : 'No'));

        if (Paciente::where('id_persona', $personaId)->exists()) {
            return 'paciente';
        } elseif (Medico::where('id_persona', $personaId)->exists()) {
            return 'medico';
        }
        return 'usuario';
    }

    // Cerrar sesión
    public function logout()
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente');
    }
}
