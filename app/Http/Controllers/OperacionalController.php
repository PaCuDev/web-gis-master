<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperacionalController extends Controller
{
    public function getDataRedDiametro(Request $request)
    {
        $diametro = $request->input('diametro');//integer
        $geojson = DB::select('SELECT operacional.reporte_reddiametro_geojson(?) AS geojson',[$diametro]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataRedMaterial(Request $request)
    {
        $material = $request->input('material');//integer
        $geojson = DB::select('SELECT operacional.reporte_redmaterial_geojson(?) AS geojson',[$material]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataTipoRed(Request $request)
    {
        $tipored = $request->input('tipoRed');//integer
        $geojson = DB::select('SELECT operacional.reporte_tipored_geojson(?) AS geojson',[$tipored]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataTuberiaDiametro(Request $request)
    {
        $diametro = $request->input('diametro');//integer
        $geojson = DB::select('SELECT operacional.reporte_tuberiadiametro_geojson(?) AS geojson',[$diametro]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataDatoElemento(Request $request)
    {
        $codigotipo = $request->input('tipoElemento');//varchar
        $geojson = DB::select('SELECT operacional.reporte_datoselementos_geojson(?) AS geojson',[$codigotipo]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataTuberiaMaterial(Request $request)
    {
        $material = $request->input('material');//integer
        $geojson = DB::select('SELECT operacional.reporte_tuberiamaterial_geojson(?) AS geojson',[$material]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataIncidenciaTuberias(Request $request)
    {
        $fechainicio = $request->input('fecha_inicio');// entrada YYYY-mm-dd
        $fechafin = $request->input('fecha_fin');// entrada YYYY-mm-dd
        $geojson = DB::select('SELECT operacional.reporte_incidentes_tuberias_geojson(?,?) AS geojson',[$fechainicio,$fechafin]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataIncidenciaPozoEstaciones(Request $request)
    {
        $fechainicio = $request->input('fecha_inicio');// entrada YYYY-mm-dd
        $fechafin = $request->input('fecha_fin');// entrada YYYY-mm-dd
        $geojson = DB::select('SELECT operacional.reporte_incidencias_nolineales_geojson(?,?) AS geojson',[$fechainicio,$fechafin]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataAtencionIncidencia(Request $request)
    {
        $fechainicio = $request->input('fecha_inicio');// entrada YYYY-mm-dd
        $fechafin = $request->input('fecha_fin');// entrada YYYY-mm-dd
        $geojson = DB::select('SELECT operacional.reporte_estadistica_tiempoatencion_geojson(?,?) AS geojson',[$fechainicio,$fechafin]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }
    public function getDataBuzonProfundidad(Request $request)
    {
        $rango = $request->input('rangoProfundidad');//integer
        $geojson = DB::select('SELECT operacional.mapa_buzonprofundidad_geojson(?) AS geojson',[$rango]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }
    public function getDataBuzonAntiguedad(Request $request)
    {
        $rango = $request->input('rangoAntiguedad');//integer
        $geojson = DB::select('SELECT operacional.mapa_buzonprofundidad_geojson(?) AS geojson',[$rango]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataEsquinero(Request $request)
    {
        $distritocod = $request->input('distritoCod');//varchar
        $sectorcod = $request->input('sectorCod');//varchar
        $manzanacod = $request->input('manzanaCod');//varchar
        $cornercod = $request->input('cornerCod');//varchar
        $geojson = DB::select('SELECT operacional.mapa_esquineros_geojson(?, ?, ?, ?) AS geojson',[$distritocod,$sectorcod,$manzanacod,$cornercod]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }
    public function getDataTopologiaUrbanismo(Request $request)
    {
        $distritocod = $request->input('distritoCod');//varchar
        $sectorcod = $request->input('sectorCod');//varchar
        $manzanacod = $request->input('manzanaCod');//varchar
        $cornercod = $request->input('cornerCod');//varchar
        $geojson = DB::select('SELECT operacional.reporte_topologia_urbanismo_geojson(?, ?, ?, ?) AS geojson',[$distritocod,$sectorcod,$manzanacod,$cornercod]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataBuzonEstado(Request $request)
    {
        $estado = $request->input('estado');//integer
        $geojson = DB::select('SELECT operacional.mapa_buzonestado_geojson(?) AS geojson',[$estado]);
        return response($geojson[0]->geojson);
    }
    public function getDataEstructuraNoLineales(Request $request)
    {
        $tipoestructura = $request->input('tiponolineal');//integer
        $geojson = DB::select('SELECT operacional.obtener_fichanolineal_geojson(?) AS geojson',[$tipoestructura]);
        return response($geojson[0]->geojson);
    }
    public function getDataPTAR(Request $request)
    {
        $geojson = DB::select('SELECT operacional.obtener_ptar_geojson() AS geojson');
        return response($geojson[0]->geojson);
    }

    public function getDataDiametro()
    {
        $result = DB::select('SELECT * FROM operacional.listar_diametro()');
        return response($result)
        ->header('Content-Type', 'application/json');
    }
    public function getDataTipoNoLineales()
    {
        $result = DB::select('SELECT * FROM operacional.listar_nolineal()');
        return response($result)
        ->header('Content-Type', 'application/json');
    }
    public function getDataReporteIncidente()
    {
        $result = DB::select('SELECT * FROM operacional.listar_repincidentes()');
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getDataMaterial()
    {
        $result = DB::select('SELECT * FROM operacional.listar_material()');
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getDataListaTipoRed()
    {
        $result = DB::select('SELECT * FROM operacional.listar_tipored()');
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getDataTipoElemento()
    {
        $result = DB::select('SELECT * FROM operacional.listar_tipoelemento()');
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getDataRangoProfundidad()
    {
        $result = DB::select('SELECT * FROM operacional.listar_rangoprofundidad()');
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getDataDistritoCod()
    {
        $result = DB::select('SELECT * FROM operacional.listar_distritocod()');
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getDataSectorCod(Request $request)
    {
        $distrito = $request->input('distrito');
        $result = DB::select('SELECT * FROM operacional.listar_sectorcod(?)',[$distrito]);
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getDataManzanaCod(Request $request)
    {
        $sector = $request->input('sector');
        $result = DB::select('SELECT * FROM operacional.listar_manzanacod(?)',[$sector]);
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getDataCornerCod(Request $request)
    {
        $manzana = $request->input('manzana');
        $result = DB::select('SELECT * FROM operacional.listar_cornercod(?)',[$manzana]);
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getDataEstado()
    {
        $result = DB::select('SELECT * FROM operacional.listar_estado()');
        return response($result)
        ->header('Content-Type', 'application/json');
    }
}
