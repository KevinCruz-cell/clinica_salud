<?php
// app/Models/Consultorio.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultorio extends Model
{
    use HasFactory;

    protected $table = 'consultorios';
    protected $primaryKey = 'id_consultorio';

    public $timestamps = false;

    protected $fillable = [
        'descripcion'
    ];

    // Relación con médicos
    public function medicos()
    {
        return $this->hasMany(Medico::class, 'id_consultorio');
    }
}
