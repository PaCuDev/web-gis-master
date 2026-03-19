<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zonas extends Model
{
    use HasFactory;

    // Nombre de la tabla asociada
    protected $table = 'georeferencia.zonas';

    // Definir los campos que son asignables en masa
    protected $fillable = ['zona'];
}
