<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ciclo extends Model
{
    use HasFactory;

    // Nombre de la tabla asociada
    protected $table = 'comercial.ciclos';

    // Definir los campos que son asignables en masa
    protected $fillable = ['idciclo','nombre'];
}
