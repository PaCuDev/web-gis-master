<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TipoRedControllerTest extends TestCase
{
    public function test_get_data_tipo_red_success()
    {
        // Mock del resultado esperado de la consulta
        $expectedGeojson = [
            "type" => "FeatureCollection",
            "features" => []
        ];

        // Mock de la consulta a la base de datos
        DB::shouldReceive('select')
            ->once()
            ->with('SELECT operacional.reporte_tipored_geojson(?) AS geojson', ['2'])
            ->andReturn([(object)['geojson' => $expectedGeojson]]);

        // Simulación de la petición
        $response = $this->postJson('/data-tipo-red', ['tipoRed' => 2]);

        // Afirmar que la respuesta es exitosa y tietipoRedne el contenido esperado
        $response->assertStatus(200)
                ->assertHeader('Content-Type', 'application/json')
                ->assertJson(['type' => 'FeatureCollection', 'features' => []]);
    }

    public function test_get_data_tipo_red_invalid_tipoRed()
    {
        // Simulación de la petición con un valor inválido
        $response = $this->postJson('/data-tipo-red', ['tipoRed' => 'invalid']);

        // Afirmar que la respuesta es un error 422 (Unprocessable Entity)
        $response->assertStatus(422);
    }

    public function test_get_data_tipo_red_provided()
    {
        // Simulación de la petición sin enviar `tipoRed`
        $response = $this->postJson('/data-tipo-red');

        // Afirmar que la respuesta es un error 422 (Unprocessable Entity)
        $response->assertStatus(422);
    }
}
