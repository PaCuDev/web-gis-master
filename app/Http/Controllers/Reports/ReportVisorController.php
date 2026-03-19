<?php

namespace App\Http\Controllers\Reports;

use App\Exports\TableExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ReportVisorController extends Controller
{
    public function generate(Request $request)
    {
        try {
            $nameFile = 'reportVisor';
            $mapImage = $request->input('mapImage');
            $featuresToPdf = $request->input('featuresToPdf');
            $titlePdf = $request->input('titlePdf');
            $isPortrait = $request->input('isPortrait') ? 1 : 0;
            $withoutPdfTable = $request->input('withoutPdfTable') ? 1 : 0;
            $printSize = $request->input('printSize') ?? 'A4';

            $currentDateUnix = Carbon::now()->timestamp;
            $currentDate = Carbon::now();
            $pdf = Pdf::loadView('template.visor-general-template', [
                'mapImage' => $mapImage,
                'featuresToPdf' => collect($featuresToPdf),
                'titlePdf' => $titlePdf,
                'date' => $currentDate,
                'withoutPdfTable' => $withoutPdfTable
            ])->setPaper($printSize, $isPortrait ? 'portrait' : 'landscape');

            return $pdf->download("{$nameFile}-{$currentDateUnix}.pdf");
            
        } catch (\Exception $e) {
            Log::error('Error al generar el PDF: ' . $e->getMessage(), [
                'stack' => $e->getTraceAsString(),
                'request' => $request->all() 
            ]);
        }

    }
    
    public function generateExcel(Request $request)
    {
        try {
            // Asumimos que withoutPdfTable ya contiene los datos que quieres exportar
            $nameFile = 'reportVisor';
            $featuresToPdf = $request->input('featuresToPdf');
            $titlePdf = $request->input('titlePdf');
            $currentDateUnix = Carbon::now()->timestamp;

            // Descargar el archivo Excel
            return Excel::download(new TableExport($featuresToPdf, [], $titlePdf), "{$nameFile}-{$currentDateUnix}.xlsx");
        } catch (\Exception $e) {
            Log::error('Error al generar el PDF: ' . $e->getMessage(), [
                'stack' => $e->getTraceAsString(),
                'request' => $request->all() 
            ]);
        }
        

    }
    public function visualizarPDF(Request $request)
    {
        try {
            $nameFile = 'reportVisor';
            $mapImage = $request->input('mapImage');
            $featuresToPdf = $request->input('featuresToPdf');
            $titlePdf = $request->input('titlePdf');
            $isPortrait = $request->input('isPortrait') ? 1 : 0;
            $withoutPdfTable = $request->input('withoutPdfTable') ? 1 : 0;
            $height = $isPortrait ? '750' : '450';

            $currentDateUnix = Carbon::now()->timestamp;
            $currentDate = Carbon::now();
            $pdf = Pdf::loadView('template.visor-general-template', [
                'mapImage' => $mapImage,
                'featuresToPdf' => collect($featuresToPdf),
                'titlePdf' => $titlePdf,
                'date' => $currentDate,
                'withoutPdfTable' => $withoutPdfTable,
                'height' => $height
            ])->setPaper('a4', $isPortrait ? 'portrait' : 'landscape');

            return $pdf->stream("{$nameFile}-{$currentDateUnix}.pdf");
            
        } catch (\Exception $e) {
            Log::error('Error al generar el PDF: ' . $e->getMessage(), [
                'stack' => $e->getTraceAsString(),
                'request' => $request->all() 
            ]);
        }

    }
}
