<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    protected $fillable=[
        'usuario','estado','contrasenia','fecha_creacion','id_empleado'
    ];

    public function roles()
    {
        return $this->belongsToMany(Role::class,'usuario_rols','id_usuario','id_rol');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class,'id_empleado');
    }


}
