<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Periodo extends Model
{
    use HasFactory;

    // Nombre de la tabla asociada
    protected $table = 'comercial.periodos';

    // Definir los campos que son asignables en masa
    protected $fillable = ['idperiodo','idciclo','anno','periodo'];
}
