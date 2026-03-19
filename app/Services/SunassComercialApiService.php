<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SunassComercialApiService
{
    protected $username;
    protected $password;
    protected $baseUrl;

    public function __construct()
    {
        $this->username = env('SUNASS_API_USERNAME');
        $this->password = env('SUNASS_API_PASSWORD');
        $this->baseUrl = env('SUNASS_API_BASE_URL');
    }

    // Método para hacer la solicitud a la API
    public function fetchDataApi($table = '',array $params = [])
    {
        
        try{
            $url = $this->baseUrl . $table;
            $response = Http::withBasicAuth($this->username, $this->password)
                ->post($url, $params); 

            if ($response->successful()) {
                // Obtener el contenido JSON del response
                $responseData = $response->json();

                // Agregar las propiedades $url y $params al array de respuesta
                $responseData['url'] = $url;
                $responseData['params'] = $params;

                return $responseData;
            }

            Log::error('Error en la API Sunass: ' . $response->body());
            return [
                'error' => true,
                'message' => 'Error al consumir la API',
                'details' => $response->body()
            ];

        } catch (\Exception $e) {
            Log::error('Excepción en SunassApiService: ' . $e->getMessage());
            return [
                'error' => true,
                'message' => 'Ocurrió un error al procesar la solicitud',
                'details' => $e->getMessage()
            ];
        }
    }
}