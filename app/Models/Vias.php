<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vias extends Model
{
    use HasFactory;

    protected $table = 'georeferencia.vias';

    protected $fillable = ['streetname','name','district'];
}
