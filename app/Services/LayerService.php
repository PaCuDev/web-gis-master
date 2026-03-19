<?php

namespace App\Services;

use App\Models\Distrito;
use App\Models\Sector;
use App\Models\Ciclo;
use App\Models\Periodo;
use App\Models\Localidad;
use Exception;
use Illuminate\Support\Facades\DB;
use App\Constants\SchemaConstants;

class LayerService
{
    /**
     * Obtiene los datos de la tabla según el tipo de capa.
     *
     * @param string $layerType
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getDataByLayerType(string $layerType, string $valueId = null, string $page = null, string $perPage = null)
    {
        $offset = isset($page) ? ($page - 1) * $perPage : null;   

        switch ($layerType) {
            case 'Usuarios - Cajas de Agua':
                if(isset($valueId)){
                    $responseFichaComercial = DB::select("SELECT distrito,sector,subsector,manzana,direccion,nombre_cliente,tipo_servicio,condicion_predio,tipo_construccion,nro_personas,material_predio,tipo_abastecimiento_agua,tipo_almacenamiento,estado_conexion_agua,serial_medidor,marca_medidor,diametro_medidor,estado_medidor,localizacion_caja_agua,material_caja_agua,condicion_caja_agua,fugas,imagen_agua,imagen_fachada,codigo_predio,codigo_suministro,'G' as generar_ficha_comercial FROM comercial.datos_ficha_por_id(?) AS datos",[$valueId]);

                    $responseFichaComercialAttach = DB::select('SELECT *
                    FROM comercial.fichacomercial_attach fa 
                    WHERE fa.rel_globalid = ?',[$valueId]);
                    
                    if( count($responseFichaComercial) > 0 ) {
                        foreach ($responseFichaComercialAttach as $key => $value) {
                            if($value->att_name == $responseFichaComercial[0]->imagen_agua){
                                $streamContent = stream_get_contents($value->data);
                                $base64Image = 'data:' . $value->content_type . ';base64,' . base64_encode($streamContent);
                                $responseFichaComercial[0]->imagen_agua = ["urlData" => $base64Image, "fileName" => $value->att_name, "status" => $this->isValidDataURL($base64Image)];
                            }
                            if($value->att_name == $responseFichaComercial[0]->imagen_fachada){
                                $streamContent = stream_get_contents($value->data);
                                $base64Image = 'data:' . $value->content_type . ';base64,' . base64_encode($streamContent);
                                $responseFichaComercial[0]->imagen_fachada = ["urlData" => $base64Image, "fileName" => $value->att_name, "status" => $this->isValidDataURL($base64Image)];
                            }
                        }
                    }
                    return $responseFichaComercial;
                }else{
                    if(isset($offset)){
                        $query = "SELECT * FROM georeferencia.datos_ficha_comercial_corto_por_codigo('') AS datos LIMIT ? OFFSET ?";
                        $data = DB::select($query, [$perPage, $offset]);
                        $countQuery = "SELECT COUNT(*) as total FROM georeferencia.datos_ficha_comercial_corto_por_codigo('')";
                        $total = DB::select($countQuery)[0]->total;
                        return response()->json([
                            'data' => $data,
                            'total' => $total,
                            'current_page' => $page,
                            'per_page' => $perPage,
                            'last_page' => ceil($total / $perPage)
                        ]);
                    }else{
                        return DB::select("SELECT * FROM georeferencia.datos_ficha_comercial_corto_por_codigo('') AS datos");
                    }
                }
            case 'Usuarios - Desagüe':
                $responseFichaComercial = DB::select("SELECT distrito,sector,subsector,manzana,direccion,nombre_cliente,tipo_servicio,condicion_predio,tipo_construccion,nro_personas,material_predio,tipo_abastecimiento_des,tipo_almacenamiento,estado_conexion_des,localizacion_caja_des,material_caja_des,condicion_caja_des,diametro_tubo,material_conexion_des,imagen_desague,imagen_fachada,codigo_predio,codigo_suministro,'G' as generar_ficha_comercial FROM comercial.datos_fichadesague_por_id(?) AS datos",[$valueId]);
                $responseFichaComercialAttach = DB::select('SELECT *
                FROM comercial.fichadesague_attach fa 
                WHERE fa.rel_globalid = ?',[$valueId]);
                if( count($responseFichaComercial) > 0 ) {
                    foreach ($responseFichaComercialAttach as $key => $value) {
                        if($value->att_name == $responseFichaComercial[0]->imagen_desague){
                            $streamContent = stream_get_contents($value->data);
                            $base64Image = 'data:' . $value->content_type . ';base64,' . base64_encode($streamContent);
                            $responseFichaComercial[0]->imagen_desague = ["urlData" => $base64Image, "fileName" => $value->att_name, "status" => $this->isValidDataURL($base64Image)];
                        }
                        if($value->att_name == $responseFichaComercial[0]->imagen_fachada){
                            $streamContent = stream_get_contents($value->data);
                            $base64Image = 'data:' . $value->content_type . ';base64,' . base64_encode($streamContent);
                            $responseFichaComercial[0]->imagen_fachada = ["urlData" => $base64Image, "fileName" => $value->att_name, "status" => $this->isValidDataURL($base64Image)];
                        }
                    }
                }
                return $responseFichaComercial;
            case 'Lotes':
                if(isset($offset)){
                    $query = "SELECT * FROM georeferencia.datos_lotes_por_codigo('') AS datos LIMIT ? OFFSET ?";
                    $data = DB::select($query, [$perPage, $offset]);
                    $countQuery = "SELECT COUNT(*) as total FROM georeferencia.datos_lotes_por_codigo('')";
                    $total = DB::select($countQuery)[0]->total;
                    return response()->json([
                        'data' => $data,
                        'total' => $total,
                        'current_page' => $page,
                        'per_page' => $perPage,
                        'last_page' => ceil($total / $perPage)
                    ]);
                }else{
                    return DB::select("SELECT * FROM georeferencia.datos_lotes_por_codigo('') AS datos");
                }
            case 'Manzanas':
                if(isset($offset)){
                    $query = "SELECT * FROM georeferencia.datos_manzanas_por_codigo('') AS datos LIMIT ? OFFSET ?";
                    $data = DB::select($query, [$perPage, $offset]);
                    $countQuery = "SELECT COUNT(*) as total FROM georeferencia.datos_manzanas_por_codigo('')";
                    $total = DB::select($countQuery)[0]->total;
                    return response()->json([
                        'data' => $data,
                        'total' => $total,
                        'current_page' => $page,
                        'per_page' => $perPage,
                        'last_page' => ceil($total / $perPage)
                    ]);
                }else{
                    return DB::select("SELECT * FROM georeferencia.datos_manzanas_por_codigo('') AS datos");
                }
            case 'Vias':
                if(isset($offset)){
                    $query = "SELECT * FROM georeferencia.datos_via_por_nombre('') AS datos LIMIT ? OFFSET ?";
                    $data = DB::select($query, [$perPage, $offset]);
                    $countQuery = "SELECT COUNT(*) as total FROM georeferencia.datos_via_por_nombre('')";
                    $total = DB::select($countQuery)[0]->total;
                    return response()->json([
                        'data' => $data,
                        'total' => $total,
                        'current_page' => $page,
                        'per_page' => $perPage,
                        'last_page' => ceil($total / $perPage)
                    ]);
                }else{
                    return DB::select("SELECT * FROM georeferencia.datos_via_por_nombre('') AS datos");
                }
            case 'Sector':
                $sectorList = Sector::select('id','sector','district');
                if(isset($valueId)) $sectorList = $sectorList->where('district', '=', $valueId);
                return $sectorList->get();
            case 'Distrito':
                $distritoList = Distrito::select('id','district','valor')->get();
                return $distritoList;
            case 'Ciclo':
                $cicloList = Ciclo::select('idciclo','nombre')->get();
                return $cicloList;
            case 'Periodo':
                $periodoList = Periodo::select('idperiodo','idciclo','anno','periodo')->get();
                return $periodoList;
            case 'Localidad':
                $localidadList = Localidad::select('idlocalidad','nombre','estado')->where('estado','=',1)->get();
                return $localidadList;
            case 'Buzones':
                return DB::select('SELECT m.district as Distrito, f.manzana as Manzana, f.gasfitero as Gasfitero, f.observation as Observación
                FROM operacional.fichabuzon f  
                INNER JOIN georeferencia.manzanas m 
                ON f.manzana = m.manzana
                WHERE f.globalid = ?',[$valueId]);
            case 'Ficha Esquina':
                return DB::select('SELECT m.district as Distrito, f.manzana as Manzana, f.gasfitero as Gasfitero
                FROM operacional.fichaesquina f  
                INNER JOIN georeferencia.manzanas m 
                ON f.manzana = m.manzana
                WHERE f.globalid = ?',[$valueId]);
            case 'Ficha Técnica':
                return DB::select('SELECT m.district as Distrito, f.manzana as Manzana, f.gasfitero as Gasfitero
                FROM operacional.fichatecnica f  
                INNER JOIN georeferencia.manzanas m 
                ON f.manzana = m.manzana
                WHERE f.globalid = ?',[$valueId]);
            default:
                throw new Exception('Tipo de capa no reconocida');
        }
    }

    public function getDataByElementFilter(string $layer,string $elementId)
    {
        switch ($layer) {
            case 'Usuarios - Cajas de Agua':
                return DB::table(DB::raw("georeferencia.datos_ficha_por_codigo(?) AS datos"))
                ->select(["datos.nombre_cliente as Propietario","datos.tipo_servicio as Servicios","datos.condicion_predio as Condición","datos.tipo_construccion as Tipo Vivienda","datos.nro_personas as Nro Habitantes","datos.material_predio as Tipo Construcción","datos.tipo_abastecimiento as Red de Agua","datos.tipo_almacenamiento as Almacenamiento","datos.estado_conexion_agua as Estado Conexión","datos.serial_medidor as Medidor", "datos.marca_medidor as Marca","datos.diametro_medidor as Diametro","datos.estado_medidor as Estado"])
                ->setBindings([$elementId])
                ->get();
            case 'Manzanas':
                return DB::table(DB::raw("georeferencia.datos_manzanas_por_codigo(?) AS datos"))
                ->select(["datos.distrito as Distrito","datos.sector as Sector","datos.subsector as Sub Sector","datos.manzana as Manzana","datos.longitud as Longitud","datos.area as Area"])
                ->setBindings([$elementId])
                ->get();
            case 'Vias':
                return DB::table(DB::raw("georeferencia.datos_via_por_nombre(?) AS datos"))
                ->select(["datos.distrito as Distrito","datos.tipo as Tipo Vía","datos.via as Vía","datos.longitud as Longitud"])
                ->setBindings([$elementId])
                ->get();
            case 'Lotes':
                // Ejecutar la consulta principal
                return DB::table(DB::raw("georeferencia.datos_lotes_por_codigo(?) AS datos"))
                ->select(["datos.distrito as Distrito","datos.manzana as Manzana","datos.lote as Lote","datos.longitud as Longitud","datos.area as Area"])
                ->setBindings([$elementId])
                ->get();
            case 'TipoVias':
                return DB::select("SELECT CASE WHEN codigo = 'PJE' THEN 'PASJ'  WHEN codigo = 'JR' THEN 'JIR' WHEN codigo = 'AV' THEN 'AV.' WHEN codigo = 'CLL' THEN 'CLL.' WHEN codigo = 'PROL' THEN 'PROL.' ELSE codigo || '.'  END AS codigo, valor FROM soporte.streettype_values AS datos");
            default:
                throw new Exception('Tipo de capa no reconocida');
        }
    }

    private function isValidDataURL($dataURL) {
        // Patrón para validar la estructura de la Data URL
        $pattern = '/^data:([a-zA-Z0-9\-\/+\.]+)?(;base64)?,[a-zA-Z0-9+\/]+={0,2}$/';
        if (!preg_match($pattern, $dataURL)) {
            return false;
        }
    
        // Separar encabezado y datos
        list($header, $data) = explode(',', $dataURL, 2);
    
        // Verificar si los datos son Base64 decodificables
        $decodedData = base64_decode($data, true);
        if ($decodedData === false) {
            return false;
        }
    
        // Verificar si los datos decodificados son una imagen válida
        $image = @imagecreatefromstring($decodedData);
        if ($image === false) {
            return false; // No es una imagen válida
        }
    
        // Liberar recursos de imagen
        imagedestroy($image);
    
        return true; // Es una Data URL válida que contiene una imagen
    }

    public function getDataByType(string $type, string $elementId, $page = null, $perPage = null)
    {
        // Obtener configuración basada en el tipo
        $config = config("schemas.types.$type");

        if (!$config) {
            throw new Exception("El tipo '$type' no está definido en la configuración.");
        }

        // Extraer valores de la configuración
        $schema = $config['schema'];
        $function = $config['function'];
        $fields = $config['fields'];
        $pagination = $config['pagination'] ?? false;  // Determinar si se debe usar paginación
        $attachQuery = $config['attach_query'] ?? null;  // Query adicional para archivos adjuntos

        if($type === 'Usuarios - Cajas de Agua' || $type === 'Usuarios - Desagüe') array_push($fields, DB::raw("'G' as \"Ficha Comercial\""));

        // Ejecutar la consulta principal
        $query = DB::table(DB::raw("$schema.$function"))
            ->select($fields)
            ->setBindings([$elementId]);

        // Si se requiere paginación, aplicamos LIMIT y OFFSET
        if ($pagination && isset($page) && isset($perPage)) {
            $offset = ($page - 1) * $perPage;
            $query->limit($perPage)->offset($offset);
        }

        $data = $query->get();
        // Si hay una consulta adicional, ejecutarla
        if ($attachQuery) {
            $attachData = DB::select($attachQuery, [$elementId]);

            // Procesar los archivos adjuntos
            if (count($data) > 0 && count($attachData) > 0) {
                foreach ($attachData as $attach) {
                    foreach ($data as $key => $row) {

                        if (isset($row->{'Imagen Caja de Agua'}) && $attach->att_name == $row->{'Imagen Caja de Agua'}) {
                            $streamContent = stream_get_contents($attach->data);
                            $base64Image = 'data:' . $attach->content_type . ';base64,' . base64_encode($streamContent);
                            $data[$key]->{'Imagen Caja de Agua'} = [

                                "urlData" => $base64Image,
                                "fileName" => $attach->att_name,
                                "status" => $this->isValidDataURL($base64Image)
                            ];
                        }

                        if (isset($row->{'Imagen Fachada'}) && $attach->att_name == $row->{'Imagen Fachada'}) {
                            $streamContent = stream_get_contents($attach->data);
                            $base64Image = 'data:' . $attach->content_type . ';base64,' . base64_encode($streamContent);
                            $data[$key]->{'Imagen Fachada'} = [
                                "urlData" => $base64Image,
                                "fileName" => $attach->att_name,
                                "status" => $this->isValidDataURL($base64Image)
                            ];
                        }

                        if (isset($row->{'Imagen Buzón de Desagüe'}) && $attach->att_name == $row->{'Imagen Buzón de Desagüe'}) {
                            $streamContent = stream_get_contents($attach->data);
                            $base64Image = 'data:' . $attach->content_type . ';base64,' . base64_encode($streamContent);
                            $data[$key]->{'Imagen Buzón de Desagüe'} = [

                                "urlData" => $base64Image,
                                "fileName" => $attach->att_name,
                                "status" => $this->isValidDataURL($base64Image)
                            ];
                        }

                        if (isset($row->{'Imagen Ficha Tecnica'})) {
                            $streamContent = stream_get_contents($attach->DATA);
                            $base64Image = 'data:' . $attach->content_type . ';base64,' . base64_encode($streamContent);
                            $data[$key]->{'Imagen Ficha Tecnica'} = [

                                "urlData" => $base64Image,
                                "fileName" => $attach->att_name,
                                "status" => $this->isValidDataURL($base64Image)
                            ];
                        }
                    }
                }
            }
        }

        // Si hay paginación, obtenemos el total de registros
        if ($pagination && isset($page) && isset($perPage)) {
            $countQuery = DB::table(DB::raw("$schema.$function as datos"))
                ->select(DB::raw('COUNT(*) as total'))
                ->setBindings([$elementId])
                ->first();

            $total = $countQuery->total;
            return response()->json([
                'data' => $data,
                'total' => $total,
                'current_page' => $page,
                'per_page' => $perPage,
                'last_page' => ceil($total / $perPage)
            ]);
        }

        // Si no hay paginación, simplemente devolver los datos
        return $data;
    }

}

?>
