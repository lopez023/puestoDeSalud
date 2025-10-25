<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable=[
        'Rol','descripcion'
    ];

    public function usuario()
    {
        return $this->belongsToMany(Usuario::class,'usuario_rols','id_usuario','id_rol');
    }
}
