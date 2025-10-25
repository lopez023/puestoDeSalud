<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;


    protected $fillable = [
        'nombre',
        'apellido',
        'especialidad',
        'telefono',
        'correo'
    ];

    public function citas()
    {
        return $this->belongsToMany(Cita::class, 'cita_empleados', 'id_empleado', 'id_citas');
    }

    public function usuario(){
        return $this->hasOne(Usuario::class,'id_empleado');
    }
}
