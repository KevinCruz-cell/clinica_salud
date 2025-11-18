<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsignaEspecialidad extends Model
{
    use HasFactory;

    protected $table = 'asigna_especialidad';
    protected $primaryKey = 'id_asigna_especialidad';

    public $timestamps = false;

    protected $fillable = [
        'id_medico',
        'id_especialidad'
    ];

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'id_medico');
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'id_especialidad');
    }

    // **NUEVA RELACIÓN: Citas que usan esta asignación**
    public function citas()
    {
        return $this->hasMany(Cita::class, 'id_asigna_especialidad');
    }
}
