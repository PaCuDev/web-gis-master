<?php

namespace App\Http\Controllers;

use App\Services\LayerService;
use Illuminate\Http\Request;

class CategoriaCatastralController extends Controller
{
    protected $layerService;

    // Inyección del servicio en el controlador
    public function __construct(LayerService $layerService)
    {
        $this->layerService = $layerService;
    }

    /**
     * Muestra los datos según el tipo de capa.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function showLayerData(Request $request)
    {
        $layerType = $request->input('layer_type');
        $valueId = $request->input('valueId') ?? null;
        $page = $request->input('page', 1) ?? null;
        $perPage = $request->input('perPage', 10) ?? null; // Registros por página, por defecto 10

        try {
            // Usa el servicio para obtener los datos según el tipo de capa
            $data = $this->layerService->getDataByLayerType($layerType, $valueId, $page, $perPage);

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function getDataElement(Request $request)
    {
        $elementId = $request->input('elementId');
        $layer = $request->input('layer');

        try {
            // Usa el servicio para obtener los datos según el tipo de capa
            $data = $this->layerService->getDataByType($layer,$elementId);

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function getDataElementFilter(Request $request)
    {
        $elementId = $request->input('elementId');
        $layer = $request->input('layer');

        try {
            // Usa el servicio para obtener los datos según el tipo de capa
            $data = $this->layerService->getDataByElementFilter($layer,$elementId);

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
    public function getDataStreetType(Request $request)
    {
        $elementId = 1;
        $layer = 'TipoVias';

        try {
            // Usa el servicio para obtener los datos según el tipo de capa
            $data = $this->layerService->getDataByElementFilter($layer,$elementId);

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
