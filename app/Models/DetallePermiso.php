<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetallePermiso extends Model
{
    use HasFactory;

    protected $table = 'detalle_permiso';
    protected $primaryKey = 'id_detalle_permiso';

    protected $fillable = [
        'user_id',
        'id_permiso',
        'estado',
    ];

    public function permiso()
    {
        return $this->belongsTo(Permiso::class, 'id_permiso', 'id_permiso');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
