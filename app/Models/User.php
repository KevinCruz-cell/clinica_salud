<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'tipo_usuario',
        'cedula_profesional',
        'especialidad',
        'telefono',
        'fecha_nacimiento'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'fecha_nacimiento' => 'date'
    ];

    // Relaciones
    public function persona()
    {
        return $this->hasOne(Persona::class, 'id_user');
    }

    public function medico()
    {
        return $this->hasOne(Medico::class, 'id_user');
    }

    public function paciente()
    {
        return $this->hasOne(Paciente::class, 'id_user');
    }

    // Métodos de utilidad
    public function isMedico()
    {
        return $this->tipo_usuario === 'medico';
    }

    public function isPaciente()
    {
        return $this->tipo_usuario === 'paciente';
    }

    public function getNombreCompletoAttribute()
    {
        if ($this->persona) {
            return $this->persona->nombre . ' ' . $this->persona->apellido_paterno . ' ' . $this->persona->apellido_materno;
        }
        return $this->name;
    }
}
