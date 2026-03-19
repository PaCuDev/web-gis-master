<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permiso extends Model
{
    use HasFactory;

    protected $table = 'permisos';
    protected $primaryKey = 'id_permiso';

    protected $fillable = [
        'descripcion',
        'estado',
    ];

    public function permiso()
    {
        return $this->hasMany(Permiso::class, 'id_permiso', 'id_permiso');
    }

    public function detallePermisos()
    {
        return $this->hasMany(DetallePermiso::class, 'id_permiso', 'id_permiso');
    }

}
