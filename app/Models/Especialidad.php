<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Especialidad extends Model
{
    use HasFactory;

    protected $table = 'especialidades';
    protected $primaryKey = 'id_especialidad';

    public $timestamps = false;

    protected $fillable = [
        'descripcion'
    ];

    public function medicos()
    {
        return $this->belongsToMany(Medico::class, 'asigna_especialidad', 'id_especialidad', 'id_medico');
    }
}
