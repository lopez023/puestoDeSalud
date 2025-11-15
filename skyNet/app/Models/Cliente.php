<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable=[
        'nombre','correo','telefono'
    ];

    public function cuenta(){
        return $this->hasMany(Cuenta::class,'idCliente');
    }

}
