<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SunassComercialApiService;
use App\Services\LayerService;
use Illuminate\Support\Facades\DB;
use App\Utils\Mapping;
use Barryvdh\DomPDF\Facade\Pdf;

class ComercialController extends Controller
{
    protected $sunassApiService;
    protected $layerService;

    // Inyectar el servicio en el controlador
    public function __construct(SunassComercialApiService $sunassApiService, LayerService $layerService)
    {
        $this->sunassApiService = $sunassApiService;
        $this->layerService = $layerService;
    }

    public function getDataCycles(Request $request)
    {
        $mapping = Mapping::getMapping();
        $URI = 'ciclos';
        $params = $request->all();
        $renameParams = $this->renameNestedProperties($params, $mapping);
        $result = $this->sunassApiService->fetchDataApi($URI,$renameParams);
        // Verificar si la respuesta de la API contiene un error
        return $this->getResponseJson($result);
    }
    public function getDataCategory(Request $request)
    {
        $URI = 'categorias';
        $params = $request->all();
        $result = $this->sunassApiService->fetchDataApi($URI,$params);
        // Verificar si la respuesta de la API contiene un error
        return $this->getResponseJson($result);
    }

    public function getDataSectors(Request $request)
    {
        $URI = 'sectores';
        $params = $request->all();
        $result = $this->sunassApiService->fetchDataApi($URI,$params);
        // Verificar si la respuesta de la API contiene un error
        return $this->getResponseJson($result);
    }

    public function getDataBlock(Request $request)
    {
        $URI = 'manzanas';
        $params = $request->all();
        $result = $this->sunassApiService->fetchDataApi($URI,$params);
        // Verificar si la respuesta de la API contiene un error
        return $this->getResponseJson($result);
    }


    public function getDataPeriods(Request $request)
    {
        $mapping = Mapping::getMapping();
        $URI = 'periodos';
        $params = $request->all();        
        $renameParams = $this->renameNestedProperties($params, $mapping);
        $result = $this->sunassApiService->fetchDataApi($URI,$renameParams);
        return $this->getResponseJson($result);
    }

    public function getDataAtipics(Request $request)
    {
        $URI = 'atipicos';
        $params = $request->all();
        $result = $this->sunassApiService->fetchDataApi($URI,$params);
        return $this->getResponseJson($result);
    }

    public function getDataSunassAPI(Request $request)
    {
        $mapping = Mapping::getMapping();

        $URI = $request->get('uri');
        $params = $request->except('uri');
        $renameParams = $this->renameNestedProperties($params, $mapping);
        $result = $this->sunassApiService->fetchDataApi($URI,$renameParams);
        if($result){
            if($URI == 'atipicosv2'){
                $resultatipicos = (isset($result['atipicos_facturados']))?$result['atipicos_facturados']:[];
                return $this->getResponseJson($resultatipicos);
            }else{
                return $this->getResponseJson($result);
            }
        }else{
            return $this->getResponseJson($result);
        }
        
    }

    public function getDataAtipicUser(Request $request)
    {
        $URI = 'usuarios';
        $globalid = $request->input('globalid');
        $type = $request->input('type');
        $params = $request->all();
        
        if (isset($params['globalid'])) unset($params['globalid']);

        //Resultado de la API Local
        $result = $this->layerService->getDataByLayerType($type, $globalid);

        $convertObjResultApi =  isset($resultApi['resultados']) && count($resultApi['resultados']) > 0 ? (object) $resultApi['resultados'][0] : null;
        if(isset($convertObjResultApi) &&  count($result) > 0){
            foreach ($convertObjResultApi as $key => $value) {
                $result[0]->$key = $value;
            }
        }

        return $this->getResponseJson($result);
    }

    private function getResponseJson($result){
        // Verificar si la respuesta de la API contiene un error
        if (isset($result['error']) && $result['error'] === true) {
            return response()->json([
                'status' => 'error',
                'message' => $result['message'],
                'details' => $result['details']
            ], 500); // Error del servidor
        }
        
        // Devolver la respuesta exitosa como JSON
        return response()->json([
            'status' => 'success',
            'data' => $result
        ], 200);
    }
    
    public function getDataPrediosCortadoDeuda(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $geojson = DB::select('SELECT comercial.reporte_predioscortadodeuda_geojson(?) AS geojson',[$localidad]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }
    
    public function getDataConexionNuevas(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $fechainicio = $request->input('fecha_inicio');// entrada YYYY-mm-dd
        $fechafin = $request->input('fecha_fin');// entrada YYYY-mm-dd
        $geojson = DB::select('SELECT comercial.reporte_conexionesnuevas_geojson(?,?,?) AS geojson',[$localidad,$fechainicio,$fechafin]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataInventarioMedidores(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $geojson = DB::select('SELECT comercial.reporte_inventariomedidores_geojson(?) AS geojson',[$localidad]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataUsuarioConDeuda(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $meses = $request->input('nro_meses');//integer
        $geojson = DB::select('SELECT comercial.reporte_usuarioscondeuda_geojson(?,?) AS geojson',[$localidad,$meses]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataUsuarioNoFacturado(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $periodo = $request->input('periodo');//integer
        $geojson = DB::select('SELECT comercial.reporte_usuariosnofacturados_geojson(?,?) AS geojson',[$localidad,$periodo]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }
    public function getDataFichaGeneral(Request $request)
    {
        $suministros = $request->input('suministros');
    
        $suministros = array_map(function($suministro) {
            return str_pad($suministro, 8, '0', STR_PAD_LEFT); 
        }, $suministros);


        $suministrosString = '{' . implode(',', $suministros) . '}'; 
        $geojson = DB::select('SELECT comercial.reporte_comercial_total_json(?) AS geojson',[$suministrosString]);
        
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataUsuarioAtipicos(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $periodo = $request->input('periodo');//integer
        $meses = $request->input('nro_meses');//integer
        $geojson = DB::select('SELECT comercial.reportes_atipicos_geojson(?,?,?) AS geojson',[$localidad,$periodo,$meses]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }
    public function getDataAnalisisDeuda(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $rangomenor = $request->input('rango_menor');//numeric
        $rangomayor = $request->input('rango_mayor');//numeric
        $geojson = DB::select('SELECT comercial.reporte_analisisdeuda_geojson(?,?,?) AS geojson',[$localidad,$rangomenor,$rangomayor]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }
    public function getDataAnalisisDeudaRecibo(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $periodo = $request->input('periodo');//integer
        $rangomenor = $request->input('rango_menor');//numeric
        $rangomayor = $request->input('rango_mayor');//numeric
        $geojson = DB::select('SELECT comercial.reporte_analisisdeudarecibo_geojson(?,?,?,?) AS geojson',[$localidad,$periodo,$rangomenor,$rangomayor]);
        return response($geojson[0]->geojson);
    }

    public function getDataCatrastroComercial(Request $request)
    {
        $province = ($request->input('province') != null)?$request->input('province'):0;//integer
        $district = ($request->input('district') != null)?$request->input('district'):0;//integer
        $localidad = ($request->input('localidad') != null)?$request->input('localidad'):0;//integer
        $sector = ($request->input('sector') != null)?$request->input('sector'):0;//integer
        $manzana = ($request->input('manzana') != null)?$request->input('manzana'):0;//integer
        $geojson = DB::select('SELECT comercial.reporte_catastrocomercial_geojson(?,?,?,?,?) AS geojson',[$province,$district,$localidad,$sector,$manzana]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }
    
    public function getDataGrandeConsumidores(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $geojson = DB::select('SELECT comercial.mapa_grandesconsumidores_geojson(?) AS geojson',[$localidad]                                                          );
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }
    
    public function getDataMedidoresMenos3000(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $geojson = DB::select('SELECT comercial.mapa_medidoresmenos3000_geojson(?) AS geojson',[$localidad]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataMedidoresMas3000(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $geojson = DB::select('SELECT comercial.mapa_medidoresmas3000_geojson(?) AS geojson',[$localidad]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataPrediosSinMedidor(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $geojson = DB::select('SELECT comercial.mapa_prediossinmedidor_geojson(?) AS geojson',[$localidad]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataCausaNoLectura(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $periodo = $request->input('periodo');//integer
        $geojson = DB::select('SELECT comercial.mapa_causanolectura_geojson(?,?) AS geojson',[$localidad,$periodo]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataPrediosACorte(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $geojson = DB::select('SELECT comercial.mapa_prediosacorte_geojson(?) AS geojson',[$localidad]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }
    
    public function getDataRutasLectura(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $rutaid = $request->input('ruta');//integer
        $geojson = DB::select('SELECT comercial.mapa_rutaslectura_geojson(?,?) AS geojson',[$localidad,$rutaid]);
        return response($geojson[0]->geojson);
    }

    public function getDataCambioDeMedidores(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $fechainicio = $request->input('fecha_inicio');// entrada YYYY-mm-dd
        $fechafin = $request->input('fecha_fin');// entrada YYYY-mm-dd
        $geojson = DB::select('SELECT comercial.reporte_cambiomedidor_geojson(?,?,?) AS geojson',[$localidad,$fechainicio,$fechafin]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataIncidentesTecnicos(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $fechainicio = $request->input('fecha_inicio');// entrada YYYY-mm-dd
        $fechafin = $request->input('fecha_fin');// entrada YYYY-mm-dd
        $geojson = DB::select('SELECT comercial.reporte_incidentestecnicos_geojson(?,?,?) AS geojson',[$localidad,$fechainicio,$fechafin]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataAtipicosPersistentes(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $periodo = $request->input('periodo');//integer
        $meses = $request->input('nro_meses');//integer

        $geojson = DB::select('SELECT comercial.reporte_atipicospersistentes_geojson(?,?,?) AS geojson',[$localidad,$periodo,$meses]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataClasificacionDePredios(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $geojson = DB::select('SELECT comercial.mapa_clasificacionpredios_geojson(?) AS geojson',[$localidad]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getDataAtipicosPromedioCategoria(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $periodo = $request->input('periodo');//integer
        $categoria = $request->input('categoria');//integer
        $porcentaje = $request->input('porcentaje');//integer
        $geojson = DB::select('SELECT comercial.reporte_atipicospromediocategoria_geojson(?,?,?,?) AS geojson',[$localidad,$periodo,$categoria,$porcentaje]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }
    public function getDataPotencialesConsumidoresFraudulentos(Request $request)
    {
        $localidad = $request->input('localidad');//integer
        $periodo = $request->input('periodo');//integer
        $categoria = $request->input('categoria');//integer
        $geojson = DB::select('SELECT comercial.mapa_posiblesfraudulentos_geojson(?,?,?) AS geojson',[$localidad,$periodo,$categoria]);
        return response($geojson[0]->geojson)
        ->header('Content-Type', 'application/json');
    }

    public function getProvincias()
    {
        $result = DB::select('SELECT * FROM comercial.listar_provincia()');
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getDistritos(Request $request)
    {
        $provincia = $request->input('provincia');
        $result = DB::select('SELECT * FROM comercial.listar_distrito(?)',[$provincia]);
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getLocalidad(Request $request)
    {
        $distrito = $request->input('distrito');
        $result = DB::select('SELECT * FROM comercial.listar_localidad(?)',[$distrito]);
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getLocalidades()
    {
        $result = DB::select('SELECT * FROM comercial.listar_localidades()');
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getSectores(Request $request)
    {
        $localidad = $request->input('localidad');
        $result = DB::select('SELECT * FROM comercial.listar_sector(?)',[$localidad]);
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getManzanas(Request $request)
    {
        $sector = $request->input('sector');
        $result = DB::select('SELECT * FROM comercial.listar_manzana(?)',[$sector]);
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getPeriodos(Request $request)
    {
        $localidad = $request->input('localidad');
        $result = DB::select('SELECT * FROM comercial.listar_periodos(?)',[$localidad]);
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getRutas(Request $request)
    {
        $localidad = $request->input('localidad');
        $result = DB::select('SELECT * FROM comercial.listar_ruta(?)',[$localidad]);
        return response($result)
        ->header('Content-Type', 'application/json');
    }

    public function getGenerarFichaComercial(Request $request)
    {
        $val_sum = $request->input('codigo_suministro') ?? null;
        $val_lote = $request->input('codigo_predio') ?? null;
        $imagen_agua = $request->input('imagen_agua') ?? null;
        $imagen_fachada = $request->input('imagen_fachada') ?? null;
        $imagen_desague = $request->input('imagen_desague') ?? null;

        $geojson = DB::select('SELECT comercial.obtener_data_ficha_comercial(?,?)',[$val_lote,$val_sum]);

        if(count($geojson)>0){
            $dataString = $geojson[0]->obtener_data_ficha_comercial ?? '';

            $dataString = str_replace(['(', ')'], '', $dataString);
            $dataArray = explode(',', $dataString);
            $dataKeys = [
                'codigo_encuesta',
                'fecha_encuesta',
                'codigo_lote_agua',
                'nro_conexion',
                'codigo_usuario',
                'tipo_servicio',
                'tipo_via',
                'direccion',
                'nro_pisos',
                'tipo_contruccion',
                'material_predio',
                'tipo_abastecimiento',
                'tipo_almacenamiento',
                'condicion_predio',
                'nro_personas',
                'nombre_cliente',
                'documento',
                'nro_telefono',
                'correo',
                'suministro_energia',
                'codigo_caja_agua',
                'primer_geopoint_x_valor',
                'primer_geopoint_y_valor',
                'estado_conexion_agua',
                'material_caja_agua',
                'condicion_caja_agua',
                'material_tapa_agua',
                'condicion_tapa_agua',
                'material_conexion_agua',
                'diametro_tubo_agua',
                'localizacion_llave_medidor',
                'localizacion_caja_agua',
                'material_superficie_agua',
                'fugas',
                'estado_medidor',
                'marca_medidor',
                'diametro_medidor',
                'serial_medidor',
                'lectura_medidor',
                'posicion_medidor',
                'medidor_profundo',
                'caja_desague',
                'segundo_geopoint_x_valor',
                'segundo_geopoint_y_valor',
                'caja_desague_profundo',
                'caja_desague_compartida',
                'codigo_lote_desague',
                'estado_conexion_desague',
                'material_caja_desague',
                'condicion_caja_desague',
                'material_tapa_desague',
                'condicion_tapa_desague',
                'material_conexion_desague',
                'diametro_tubo_desague',
                'localizacion_caja_desague',
                'material_superficie_desague',
                'numero',
                'uso_servicio',
                'uso_predio',
                'longitud_frontis_agua',
                'distancia_derecha_caja_agua',
                'distancia_caja_agua_fachada',
                'longitud_frontis_desague',
                'distancia_derecha_caja_desague',
                'distancia_caja_desague_fachada',
                'observaciones',
                'dni_tecnico_comercial',
                'codigo_asentamiento_humano',
            ];
        
            $data = [];
            foreach ($dataKeys as $index => $key) {
                $data[$key] = $dataArray[$index] ?? null;
            }
            $data['imagen_fachada'] = $imagen_fachada;
            $data['imagen_agua'] = $imagen_agua;
            $data['imagen_desague'] = $imagen_desague;
            $pdf = PDF::loadView('pdf.ficha-comercial', $data);
            $pdf->output();
            $dompdf = $pdf->getDomPDF();

            list($originalWidth, $originalHeight) = getimagesize(public_path('images/imagenconsorcio.jpg'));
            list($originalWidth2, $originalHeight2) = getimagesize(public_path('images/imaagenaguatumbes.jpg'));
            $widthInPoints = ($originalWidth * 100) / 96;
            $heightInPoints = ($originalHeight * 100) / 96;
            $scaleFactor = 0.3;
            $widthInPoints2 = (($originalWidth2 * 100) / 96) * $scaleFactor;
            $heightInPoints2 = (($originalHeight2 * 100) / 96) * 0.6;

            $halfWidth = $widthInPoints / 2;
            $halfHeight = $heightInPoints / 2;

            $halfWidth2 = $widthInPoints2 / 2;
            $halfHeight2 = $heightInPoints2 / 2;

            $canvas = $dompdf->get_canvas();
            $canvas->page_script(function ($pageNumber, $pageCount, $canvas, $fontMetrics) use ($halfWidth, $halfHeight, $halfWidth2, $halfHeight2, $widthInPoints2, $heightInPoints2){
                $pageWidth = $canvas->get_width();
                $pageHeight = $canvas->get_height();

                // Calcular la posición X para centrar horizontalmente
                $centerX = ($pageWidth - $widthInPoints2) / 2;

                // Fijar la posición Y hacia la parte inferior (ajusta según el margen deseado)
                $positionY = $pageHeight - $heightInPoints2 ; // 50 es el margen desde el borde inferior

                // Dibujar la imagen en la parte inferior y centrada horizontalmente
                $canvas->image(public_path('images/firmaconsorcio.jpg'), $centerX, $positionY, $widthInPoints2, $heightInPoints2);
            });
            return $pdf->stream('archivo.pdf');
        }
        


    }

    private function renameNestedProperties(array $data, array $mapping): array
    {
        $result = [];
    
        foreach ($data as $key => $value) {
            // Renombrar clave si está en el mapeo
            $newKey = $mapping[$key] ?? $key;
    
            // Si el valor es un objeto o un array, procesarlo recursivamente
            if (is_array($value) || is_object($value)) {
                $value = (array) $value;
            }
    
            $result[$newKey] = $value;
        }
    
        return $result;
    }
}
