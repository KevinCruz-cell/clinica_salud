<?php
// app/Http/Controllers/ConsultorioController.php

namespace App\Http\Controllers;

use App\Models\Consultorio;
use Illuminate\Http\Request;

class ConsultorioController extends Controller
{
    // Mostrar todos los consultorios (para el admin)
    public function index()
    {
        $consultorios = Consultorio::all();
        return response()->json($consultorios);
    }

    // Guardar nuevo consultorio
    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:150|unique:consultorios,descripcion'
        ]);

        $consultorio = Consultorio::create([
            'descripcion' => $request->descripcion
        ]);

        return response()->json([
            'success' => true,
            'consultorio' => $consultorio
        ]);
    }

    // Eliminar consultorio
    public function destroy($id)
    {
        $consultorio = Consultorio::findOrFail($id);
        $consultorio->delete();

        return response()->json(['success' => true]);
    }
}
