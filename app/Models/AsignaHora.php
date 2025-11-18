<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsignaHora extends Model
{
    use HasFactory;

    protected $table = 'asigna_horas';
    protected $primaryKey = 'id_asigna';

    public $timestamps = false;

    protected $fillable = [
        'id_dias',
        'id_horas'
    ];

    // Relación con día
    public function dia()
    {
        return $this->belongsTo(Dia::class, 'id_dias');
    }

    // Relación con hora
    public function hora()
    {
        return $this->belongsTo(Hora::class, 'id_horas');
    }

    public function citas()
    {
        return $this->hasMany(Cita::class, 'id_asigna');
    }

}
