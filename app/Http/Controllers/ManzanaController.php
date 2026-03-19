<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManzanaController extends Controller
{
    public function getDataManzanaSector(Request $request)
    {
        $district = $request->input('district', null);  // Parámetro opcional
        $sector = $request->input('sector', null);      // Parámetro opcional

        $geojson = DB::select('SELECT georeferencia.manzana_sector(?, ?) AS geojson', [$district, $sector]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }
}
