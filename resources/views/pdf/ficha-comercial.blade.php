<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha de Levantamiento Comercial</title>
    <style>
        /* Asegura que el pie de página esté presente en todas las páginas */
        @page {
            margin: 15;
            padding: 15;
            footer: 40px; /* Espacio reservado para el pie de página */
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            margin-bottom: 40px; /* Evitar que el contenido se sobreponga al footer */

            /* border: 1px solid black; */
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            /* padding: 10px; */
        }
        .header-left {
            width: 20%;
            border: 1px solid black;
            text-align: center;
            padding: 10px;
        }
        .header-middle {
            text-align: center;
            width: 60%;
        }
        .header-middle h1 {
            font-size: 16px;
            margin: 0;
        }
        .header-middle p {
            font-size: 10px;
            margin: 5px 0;
        }
        .header-right {
            width: 20%;
            text-align: center;
            border: 1px solid black;
        }
        .header-right img {
            max-width: 100%;
            height: auto;
        }
        .new-page {
            page-break-before: always;

        }
         /* Asegura que el pie de página esté fijo en la parte inferior */
         .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #fff;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
        }

        .footer img {
            width: 80px; /* Ajusta el tamaño de la imagen */
            height: auto;
        }

        .left-footer {
            text-align: left;
        }

        .right-footer {
            text-align: right;
        }

        img {
            width: 100%;
            height: auto;
        }

        .content {
        }
    </style>
</head>
<body>
    <div class="container">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <!-- Cuadro izquierdo -->
                <td style="width: 20%; text-align: center; vertical-align: middle; border-bottom: 1px solid #000;">
                    @php
                        $path = public_path('images/PNSU.png');
                        if (file_exists($path)) {
                            $type = pathinfo($path, PATHINFO_EXTENSION);
                            $data = file_get_contents($path);
                            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                        } else {
                            $base64 = ''; // Puedes manejar un mensaje de error aquí
                        }
                    @endphp
                    <img src="{{ $base64 }}" alt="Logo" style="max-width: 100%; height: 80px;">            </td>
                </td>

                <!-- Título en el medio -->
                <td style="width: 60%; text-align: center; vertical-align: middle; border: 1px solid transparent;padding: 2px 10px;">
                    <h1 style="margin: 0; font-size: 20px;">FICHA DE LEVANTAMIENTO COMERCIAL</h1>

                </td>

                <!-- Cuadro derecho -->
                <td style="width: 20%; text-align: center; vertical-align: middle; border: 1px solid transparent;" >
                @php
                    $path = public_path('images/imaagenaguatumbes.jpg');
                    if (file_exists($path)) {
                        $type = pathinfo($path, PATHINFO_EXTENSION);
                        $data = file_get_contents($path);
                        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                    } else {
                        $base64 = ''; // Puedes manejar un mensaje de error aquí
                    }
                @endphp

                <img src="{{ $base64 }}" alt="Logo" style="max-width: 100%; height: 80px;">            </td>
            </tr>
            <tr>
                <td style="width: 20%; border: 1px solid #000; text-align: center; vertical-align: middle;">
                    <p style="margin: 0;font-size: 10px; font-weight: bold;">Cód. Enc.:{{$codigo_encuesta}}</p>
                </td>
                <td style="width: 70%; text-align: center; vertical-align: middle; border: 1px solid transparent;padding: 2px 10px;">
                    <p style="margin: 0; font-size: 10px;">
                        PROYECTO: Relevamiento de información técnica, comercial y Desarrollo e implementación de un Sistema de información Geográfica (SIG) para usuarios y futuros clientes de la UE 002:
                    </p>
                </td>
                <td style="width: 10%; text-align: center; vertical-align: middle; border: 1px solid transparent;" >
                    <p style="margin: 0;font-size: 10px;"></p>
                </td>
            </tr>
        </table>
        <table style="width: 100%; border-collapse: collapse; table-layout: fixed;margin-top:5px;">
            <!-- Primer fila con un título -->
            <tr>
                <td colspan="8" style="text-align: center; font-size: 12px; font-weight: bold; border: 1px solid black;">INFORMACIÓN DEL PREDIO</td>
            </tr>
            
            <!-- Segunda fila con 5 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;"colspan='2'>Fecha de Encuesta</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>Código de Lote</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan='1'>Nro. de Conexión</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan='1'>Código usuario</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>Tipo de servicio</td>
            </tr>
            
            <!-- Tercera fila con 5 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>{{($fecha_encuesta)?$fecha_encuesta:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>{{($codigo_lote_agua)?$codigo_lote_agua:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan='1'>{{($nro_conexion)?$nro_conexion:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan='1'>{{($codigo_usuario)?$codigo_usuario:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>{{($tipo_servicio)?$tipo_servicio:'-'}}</td>
            </tr>
            
            <!-- Cuarta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="1">Tipo de Via</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">Direccion</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Número de Pisos</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Tipo de Construcción</td>
            </tr>
            
            <!-- Quinta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="1">{{($tipo_via)?$tipo_via:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">{{($direccion)?$direccion:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($nro_pisos)?$nro_pisos:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($tipo_contruccion)?$tipo_contruccion:'-'}}</td>
            </tr>
            
            <!-- Sexta fila con 5 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan='1'>Material del Predio</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>Tipo de Abastecimiento</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>Tipo de Almacenamiento</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>Condición del Predio</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan='1'>Nro. de Personas</td>
            </tr>
            
            <!-- Séptima fila con 5 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;">{{($material_predio)?$material_predio:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>{{($tipo_abastecimiento)?$tipo_abastecimiento:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>{{($tipo_almacenamiento)?$tipo_almacenamiento:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>{{($condicion_predio)?$condicion_predio:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;">{{($nro_personas)?$nro_personas:'-'}}</td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: center; font-size: 12px; font-weight: bold; border: 1px solid black;">INFORMACIÓN DEL CLIENTE</td>
            </tr>
            <!-- Segunda fila con 5 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>Nombre del Cliente</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>Documento</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;">Numero de teléfono</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>Correo Electrónico</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;">Suministro de Energía</td>
            </tr>
            
            <!-- Tercera fila con 5 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>{{($nombre_cliente)?$nombre_cliente:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>{{($documento)?$documento:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;">{{($nro_telefono)?$nro_telefono:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan='2'>{{($correo)?$correo:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;">{{($suministro_energia)?$suministro_energia:'-'}}</td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: center; font-size: 12px; font-weight: bold; border: 1px solid black;">DATOS DE CONEXION DE CAJA DE AGUA</td>
            </tr>
            <!-- Cuarta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Código de Caja de Agua</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Primer geopoint X valor</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Primer geopoint Y valor</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Estado de la Conexión</td>
            </tr>
            
            <!-- Quinta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($codigo_caja_agua)?$codigo_caja_agua:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($primer_geopoint_x_valor)?$primer_geopoint_x_valor:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($primer_geopoint_y_valor)?$primer_geopoint_y_valor:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($estado_conexion_agua)?$estado_conexion_agua:'-'}} </td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Material de la Caja de Agua</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Condición de la Caja de Agua</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Material de la Tapa</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Condición de la Tapa</td>
            </tr>
            
            <!-- Quinta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($material_caja_agua)?$material_caja_agua:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($condicion_caja_agua)?$condicion_caja_agua:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($material_tapa_agua)?$material_tapa_agua:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($condicion_tapa_agua)?$condicion_tapa_agua:'-'}} </td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">Material de la Conexión</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Diámetro del Tubo</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">Localización de la llave del Medidor</td>
            </tr>
            
            <!-- Quinta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">{{($material_conexion_agua)?$material_conexion_agua:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($diametro_tubo_agua)?$diametro_tubo_agua:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">{{($localizacion_llave_medidor)?$localizacion_llave_medidor:'-'}}</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">Localización de la caja</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">Material de la Superficie</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Fugas</td>
            </tr>
            
            <!-- Quinta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">{{($localizacion_caja_agua)?$localizacion_caja_agua:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">{{($material_superficie_agua)?$material_superficie_agua:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($fugas)?$fugas:'-'}}</td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: center; font-size: 12px; font-weight: bold; border: 1px solid black;">MEDIDOR</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Estado del Medidor</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Marca del Medidor</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Diámetro del Medidor</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Serial del Medidor</td>
            </tr>
            
            <!-- Quinta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($estado_medidor)?$estado_medidor:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($marca_medidor)?$marca_medidor:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($diametro_medidor)?$diametro_medidor:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($serial_medidor)?$serial_medidor:'-'}}</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">Lectura del Medidor</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">Posición del Medidor</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Medidor Profundo</td>
            </tr>
            
            <!-- Quinta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">{{($lectura_medidor)?$lectura_medidor:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">{{($posicion_medidor)?$posicion_medidor:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($medidor_profundo)?$medidor_profundo:'-'}}</td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: center; font-size: 12px; font-weight: bold; border: 1px solid black;">DATOS DE CONEXION DE CAJA DE DESAGUE</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Código de la Caja Desagüe</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Segundo geopoint X valor</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Segundo geopoint Y valor</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Caja desagüe Profundo</td>
            </tr>
            
            <!-- Quinta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($caja_desague)?$caja_desague:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($segundo_geopoint_x_valor)?$segundo_geopoint_x_valor:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($segundo_geopoint_y_valor)?$segundo_geopoint_y_valor:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($caja_desague_profundo)?$caja_desague_profundo:'-'}}</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">¿la Caja desagüe es Compartida?</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Código de Lotes</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Estado de la Conexión</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Material de la Caja de desagüe</td>
            </tr>
            
            <!-- Quinta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($caja_desague_compartida)?$caja_desague_compartida:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($codigo_lote_desague)?$codigo_lote_desague:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($estado_conexion_desague)?$estado_conexion_desague:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($material_caja_desague)?$material_caja_desague:'-'}}</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">Condición de la caja de Desagüe</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">Material de la tapa</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Condición de la Tapa</td>
            </tr>
            
            <!-- Quinta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">{{($condicion_caja_desague)?$condicion_caja_desague:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">{{($material_tapa_desague)?$material_tapa_desague:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($condicion_tapa_desague)?$condicion_tapa_desague:'-'}}</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Material de la conexión</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Diámetro del Tubo</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Localización de la caja</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Material de la Superficie</td>
            </tr>
            
            <!-- Quinta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($material_conexion_desague)?$material_conexion_desague:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($diametro_tubo_desague)?$diametro_tubo_desague:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($localizacion_caja_desague)?$localizacion_caja_desague:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($material_superficie_desague)?$material_superficie_desague:'-'}}</td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: center; font-size: 12px; font-weight: bold; border: 1px solid black;">UNIDADES DE SERVICIO</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Numero</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">Uso del servicio</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">Uso del predio</td>
            </tr>
            
            <!-- Quinta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($numero)?$numero:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">{{($uso_servicio)?$uso_servicio:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">{{($uso_predio)?$uso_predio:'-'}}</td>
            </tr>
            
        </table>
        <table style="width: 100%; border-collapse: collapse; table-layout: fixed;" >
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 12px;" colspan="3">FOTO FACHADA</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 12px;" colspan="2">FOTO CAJA DE AGUA</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 12px;" colspan="3">FOTO CAJA DESAGUE</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 2px; font-weight: bold; text-align: center; vertical-align: middle; font-size: 18px;" colspan="3">
                   
                    @if(isset($imagen_fachada['urlData']))
                        <img src="{{ $imagen_fachada['urlData'] }}" alt="Foto Fachada" style="width: 100%; object-fit: contain;height:120px;">
                    @endif
                </td>
                <td style="border: 1px solid black; padding: 2px; font-weight: bold; text-align: center; vertical-align: middle; font-size: 18px;" colspan="2">
                    @if(isset($imagen_agua['urlData']))
                        
                        <img src="{{ $imagen_agua['urlData'] }}" alt="Foto Caja de Agua" style="width: 100%; object-fit: contain;height:120px;">
                    @endif
                
                </td>
                <td style="border: 1px solid black; padding: 2px; font-weight: bold; text-align: center; vertical-align: middle; font-size: 18px;" colspan="3">
                    @if(isset($imagen_desague['urlData']))
                        <img src="{{ $imagen_desague['urlData'] }}" alt="Foto Caja de Desagüe" style="width: 100%; object-fit: contain;height:120px;">
                    @endif        
                    
                </td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: center; font-size: 12px; font-weight: bold; border: 1px solid black;">DISTANCIAS DE LAS CAJAS</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Longitud del Frontis</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">Distancia Derecha caja de agua</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">Distancia de la caja de agua a la fachada</td>
            </tr>
            
            <!-- Quinta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($longitud_frontis_agua)?$longitud_frontis_agua:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">{{($distancia_derecha_caja_agua)?$distancia_derecha_caja_agua:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">{{($distancia_caja_agua_fachada)?$distancia_caja_agua_fachada:'-'}}</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">Longitud del Frontis</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">Distancia derecha caja desagüe</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">Distancia de la caja de desagüe a la fechada</td>
            </tr>
            
            <!-- Quinta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($longitud_frontis_desague)?$longitud_frontis_desague:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">{{($distancia_derecha_caja_desague)?$distancia_derecha_caja_desague:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">{{($distancia_caja_desague_fachada)?$distancia_caja_desague_fachada:'-'}}</td>
            </tr>
            <tr>
                <td colspan="8" style="text-align: center; font-size: 12px; font-weight: bold; border: 1px solid black;">DATOS ADICIONALES</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">Observaciones</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">DNI Técnico Comercial</td>
                <td style="border: 1px solid black; padding: 2px;font-weight: bold;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">AAHH</td>
            </tr>
            
            <!-- Quinta fila con 4 cuadros -->
            <tr>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;word-wrap: break-word;" colspan="3">{{($observaciones)?$observaciones:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="2">{{($dni_tecnico_comercial)?$dni_tecnico_comercial:'-'}}</td>
                <td style="border: 1px solid black; padding: 2px;text-align: center; vertical-align: middle;font-size: 10px;" colspan="3">{{($codigo_asentamiento_humano)?$codigo_asentamiento_humano:'-'}}</td>
            </tr>
        </table>
    </div>

</body>
</html>