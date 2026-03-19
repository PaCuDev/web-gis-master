<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsuariosComercial extends Model
{
    use HasFactory;

    protected $table = 'comercial.fichacomercial';

    protected $fillable = ['meternumbe','usercode','clientName','lote'];
}
