<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dia extends Model
{
    use HasFactory;

    protected $table = 'dias';
    protected $primaryKey = 'id_dias';

    public $timestamps = false;

    protected $fillable = [
        'dias'
    ];

    // Relación con horas
    public function horas()
    {
        return $this->belongsToMany(Hora::class, 'asigna_horas', 'id_dias', 'id_horas');
    }
}
