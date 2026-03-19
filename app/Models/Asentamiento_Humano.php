<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asentamiento_Humano extends Model
{
    use HasFactory;

    // Nombre de la tabla asociada
    protected $table = 'georeferencia.aahh';

    // Definir los campos que son asignables en masa
    protected $fillable = ['aahh', 'district'];
}

?>