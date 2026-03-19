<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoteController extends Controller
{
    public function getDataUsuarioManzanaLote(Request $request)
    {
        $geojson = DB::select('SELECT comercial.usuario_manzana_lote_geojson() AS geojson');
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }
}
