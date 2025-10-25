<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActualizacionMedicamento extends Model
{
    use HasFactory;

    protected $fillable=[
        'id_medicamento','fecha','cantidadAgregado'
    ];

    public function actualizacion()
    {
        return $this->belongsTo(Medicamento::class,'id_medicamento');
    }
}
