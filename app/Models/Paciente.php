<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    use HasFactory;

    protected $table = 'pacientes';
    protected $primaryKey = 'id_paciente';

    public $timestamps = false;

    protected $fillable = [
        'id_persona'
    ];

    // Relación con persona
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'id_persona');
    }

    // **NUEVA RELACIÓN: Citas del paciente**
    public function citas()
    {
        return $this->hasMany(Cita::class, 'id_paciente');
    }
}
