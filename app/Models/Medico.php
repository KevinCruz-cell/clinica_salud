<?php
// app/Models/Medico.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
    use HasFactory;

    protected $table = 'medicos';
    protected $primaryKey = 'id_medico';

    public $timestamps = false;

    protected $fillable = [
        'id_persona',
        'id_consultorio'
    ];

    // Relación con persona
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'id_persona');
    }

    // Relación con consultorio
    public function consultorio()
    {
        return $this->belongsTo(Consultorio::class, 'id_consultorio');
    }

    // **NUEVA RELACIÓN: Especialidades del médico**
    public function especialidades()
    {
        return $this->belongsToMany(Especialidad::class, 'asigna_especialidad', 'id_medico', 'id_especialidad');
    }

    // **NUEVA RELACIÓN: Asignaciones de especialidad del médico**
    public function asignacionesEspecialidad()
    {
        return $this->hasMany(AsignaEspecialidad::class, 'id_medico');
    }
}
