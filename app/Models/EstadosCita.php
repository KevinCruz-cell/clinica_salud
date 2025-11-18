<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadosCita extends Model
{
    use HasFactory;

    protected $table = 'estados_citas'; // nombre exacto de la tabla
    protected $primaryKey = 'id_estado_cita';
    public $timestamps = false;

    protected $fillable = [
        'id_cita',
        'cancelada',
        'editada'
    ];

    // Relación con cita
    public function cita()
    {
        return $this->belongsTo(Cita::class, 'id_cita');
    }
}
