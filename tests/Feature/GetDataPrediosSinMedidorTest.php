<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class GetDataPrediosSinMedidorTest extends TestCase
{
    public function test_get_data_predios_sin_medidor_success()
    {
        // Mock del resultado esperado de la consulta
        $expectedGeojson = [
            "type" => "FeatureCollection",
            "features" => []
        ];

        // Mock de la consulta a la base de datos
        DB::shouldReceive('select')
            ->once()
            ->with('SELECT comercial.mapa_prediossinmedidor_geojson(?) AS geojson', ['3'])
            ->andReturn([(object)['geojson' => $expectedGeojson]]);

        // Simulación de la petición
        $response = $this->postJson('/data-predios-sin-medidor', ['localidad' => 3]);

        // Afirmar que la respuesta es exitosa y tiene el contenido esperado
        $response->assertStatus(200)
                ->assertHeader('Content-Type', 'application/json')
                ->assertJson(['type' => 'FeatureCollection', 'features' => []]);
    }

    public function test_get_data_predios_sin_medidor_invalid_localidad()
    {
        // Simulación de la petición con un valor inválido
        $response = $this->postJson('/data-predios-sin-medidor', ['localidad' => 'invalid']);

        // Afirmar que la respuesta es un error 422 (Unprocessable Entity)
        $response->assertStatus(422);
    }

    public function test_get_data_predios_sin_medidor_no_localidad_provided()
    {
        // Simulación de la petición sin enviar `localidad`
        $response = $this->postJson('/data-predios-sin-medidor');

        // Afirmar que la respuesta es un error 422 (Unprocessable Entity)
        $response->assertStatus(422);
    }
}