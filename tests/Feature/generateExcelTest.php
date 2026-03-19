<?php

namespace Tests\Feature;


use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use App\Http\Controllers\Reports\ReportVisorController;
use Mockery;
use Maatwebsite\Excel\Facades\Excel;

class generateExcelTest extends TestCase
{
    
    /**
     * Test to verify Excel generation
     *
     * @return void
     */
    public function test_generate_excel()
    {
        // Crear los datos de entrada (el cuerpo de la solicitud POST)
        $requestData = [
            'titlePdf' => 'MEDIDORES MENOS DE 3000 M3',
            'featuresToPdf' => [
                [
                    'localidad' => 'ZARUMILLA',
                    'ciclo' => 'Ciclo 3-ZARUMILLA',
                    'periodo' => '2024-09',
                    'nroinscripcion_v2' => '00326282',
                    'propietario' => 'SILVA DIOSES ERNAN ',
                    'direcciondistribucion' => 'CAL LAS ORQUIDEAS 0 - 1210 - 130 ',
                    'telefono' => '',
                    'correo' => '',
                    'codigocatastral' => '',
                    'distrito' => 'ZARUMILLA',
                    'sector' => '30101',
                    'manzana' => 'Sector 030101- MZ 1210',
                    'categoria' => 'DOMESTICO',
                    'tipomedicion' => 'L',
                    'medidor' => 'TA24002260',
                    'estdopredio' => 'OPERATIVO CON SERVICIO-ACTIVO',
                    'servicioscontratados' => 'AD',
                    'estadoservicio' => 'OPERATIVO CON SERVICIO-ACTIVO',
                    'montodeuda' => 0,
                    'nrocv' => '0',
                    'ultimalectura' => '38',
                    'volumenmedidor' => '38'
                ]
            ]
        ];

        // Mockear la llamada a la clase Excel para evitar la descarga real
        Excel::shouldReceive('download')
            ->once()
            ->with(Mockery::type('object'), Mockery::type('string'))
            ->andReturn('mocked-excel-file');

        // Crear un mock de la solicitud Request
        $mockRequest = Mockery::mock(Request::class);
        $mockRequest->shouldReceive('input')
            ->with('featuresToPdf')
            ->andReturn($requestData['featuresToPdf']);
        $mockRequest->shouldReceive('input')
            ->with('titlePdf')
            ->andReturn($requestData['titlePdf']);

        // Crear una instancia del controlador
        $controller = new ReportVisorController();

        // Llamar al método y verificar si el método Excel::download es invocado correctamente
        $response = $controller->generateExcel($mockRequest);

        // Verificar la respuesta (en este caso, solo asegurarse que se haya llamado la función y el mock funcione)
        $this->assertEquals('mocked-excel-file', $response);
    }
}
