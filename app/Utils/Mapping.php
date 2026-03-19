<?php

namespace App\Utils;

class Mapping {
    public static function getMapping(){
        return [
            'localidad' => 'codsuc',
            'fecha_inicio' => 'fechadesde',
            'fecha_fin' => 'fechahasta',
            'nro_meses' => 'nromeses',
            'province' => 'codprovincia',
            'district' => 'coddistrito',
            'sector' => 'codsector',
            'manzana' => 'codmanzana',
            'rango_menor' => 'valormenor',
            'rango_mayor' => 'valormayor',
            'ruta' => 'codruta',
            'categorias' => 'codcategoria',
            'ciclo' => 'codciclo',
            'periodo' => 'idperiodo'
        ];
    }
}



?>  