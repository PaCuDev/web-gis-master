<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte</title>
    <style>
        @page {
            margin: 50px 30px;
        }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        .header {
            top: -10px;
            height: 80px;
            width: 100%;
            text-align: center;
        }
        .footer {
            position: fixed;
            width: 100%;
            text-align: center;
            bottom: -20px;
        }
        .content {
            margin-top: 10px; /* Ajusta el margen superior */
            margin-bottom: 10px; /* Ajusta el margen inferior */
        }
        .bordered {
            border: 1px solid black;
            padding: 10px;
        }
        .map-image {
            width: 100%;
            text-align: center;
            margin: 10px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
            font-size: 6px;
        }
        .table-title {
            text-align: center;
            margin-bottom: 20px;
            font-size: 16px;
            font-weight: bold;
        }
        /* Salto de página antes de la tabla (para que comience en la segunda página) */
        .page-break {
            page-break-before: always;
        }
        thead th {
            background-color: #867878; 
            color: #faf9f9
        }
    </style>
</head>
<body>
    <!-- Cabecera -->
    <div class="header">
        <table width="100%">
            <tr>
                <td width="20%" style="text-align: center;">
                    <img src="{{ public_path('images/logo.png') }}" alt="Logo" width="100">
                </td>
                <td width="80%" style="text-align: center;">
                    <h1 style="margin: 0; font-size: 18px;">Unidad Ejecutora 002: Servicios de Saneamientos Tumbes</h1>
                    <h2 style="margin: 0; font-size: 14px;">GIS Tumbes</h2>
                </td>
            </tr>
        </table>
    </div>

    <!-- Pie de página -->
    <div class="footer">
    </div>

    <!-- Primera Página: Imagen del Mapa -->
    <div class="content bordered">
        <h3>Imagen de la zona seleccionada</h3>
        <img src="{{ $mapImage }}" alt="Mapa de la zona seleccionada" class="map-image" style="height: 80%; object-fit: contain;">
    </div>

    @if ($withoutPdfTable == 0)
        <!-- Salto de página para iniciar el contenido en la segunda página -->
        <div class="page-break"></div>

        <!-- Segunda Página: Título de la tabla y tabla -->
        <div class="content">
            <div class="table-title">{{ $titlePdf }}</div>

            <!-- Fragmentar la tabla en varias páginas -->
            @foreach ($featuresToPdf->chunk(400) as $index => $chunk)
                <table>
                    <thead>
                        <tr>
                            @foreach (array_keys($featuresToPdf[0]) as $property)
                                <th>{{ $property }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($chunk as $feature)
                            <tr>
                                @foreach ($feature as $value)
                                    <td>{{ $value }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endforeach
        </div>
    @endif

    <script type="text/php">
        if ( isset($pdf) ) {
            $h = $pdf->get_height();
            $w = $pdf->get_width();
            $margin = 24;
    
            $size = 10;
            $text = "Página {PAGE_NUM} de {PAGE_COUNT}";
            $font_bold = $fontMetrics->getFont("helvetica", "bold");
            $text_height = $fontMetrics->getFontHeight($font_bold, $size);
            $text_width = $fontMetrics->getTextWidth($text, $font_bold, $size);
            $y = $h - $text_height - $margin;
            $x = $w / 2 - $margin;
    
            // generated text written to every page after rendering
            $pdf->page_text($x, $y, $text, $font_bold, $size, [0, 0, 0]);
        }
     </script>
</body>
</html>