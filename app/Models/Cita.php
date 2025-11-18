<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    use HasFactory;

    protected $table = 'citas';
    protected $primaryKey = 'id_cita';
    public $timestamps = false;

    // ✔ CAMPOS COMPLETOS (incluye fecha_cita, hora_cita y estado)
    protected $fillable = [
        'id_paciente',
        'fecha',
        'fecha_cita',
        'hora_cita',
        'estado',
        'id_asigna',
        'id_asigna_especialidad'
    ];

    // Relación con paciente
    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente');
    }

    // Relación con asignación de especialidad del médico
    public function especialidadMedico()
    {
        return $this->belongsTo(AsignaEspecialidad::class, 'id_asigna_especialidad');
    }

    // Relación con horario asignado
    public function horario()
    {
        return $this->belongsTo(AsignaHora::class, 'id_asigna');
    }
}
