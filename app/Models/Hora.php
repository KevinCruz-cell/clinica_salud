<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hora extends Model
{
    use HasFactory;

    protected $table = 'horas';
    protected $primaryKey = 'id_horas';

    public $timestamps = false;

    protected $fillable = [
        'horarios'
    ];

    // Relación con días
    public function dias()
    {
        return $this->belongsToMany(Dia::class, 'asigna_horas', 'id_horas', 'id_dias');
    }
}
