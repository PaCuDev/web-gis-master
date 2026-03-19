<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Events\AfterSheet;

class TableExport implements FromCollection, WithHeadings, WithEvents, ShouldAutoSize
{
    protected $data;
    protected $headings;
    protected $title;

    // Constructor que acepta los datos a exportar
    public function __construct(array $data, $headings = [], $title = 'Reporte de Datos')
    {
        $this->data = $data;
        $this->title = $title; // El título que se desea mostrar encima de la tabla
        $this->headings = $headings;
    }

    // Implementa el método collection()
    public function collection()
    {
        return new Collection($this->data);
    }
    // Implementa el método headings() para las cabeceras
    // Implementa el método headings() para extraer las cabeceras automáticamente
    public function headings(): array
    {
        // Si los datos son una colección o array asociativo, extraemos las claves del primer elemento
        if (!empty($this->data) && is_array($this->data[0])) {
            return array_keys($this->data[0]); // Extrae las claves del primer array
        } elseif (!empty($this->data) && is_object($this->data[0])) {
            return array_keys((array)$this->data[0]); // Convierte el objeto a array y extrae las claves
        }

        // Si no se puede obtener las cabeceras, se retornan cabeceras predeterminadas
        return ['Columna1', 'Columna2', 'Columna3'];
    }

    // Eventos para personalizar la hoja, como agregar un título y dar formato
    public function registerEvents(): array
    {
        return [
            // Evento AfterSheet se ejecuta después de que la hoja se ha generado
            AfterSheet::class => function($event) {
                $sheet = $event->sheet;

                // Agregar el título en la primera fila
                $sheet->setCellValue('A1', $this->title);
                $sheet->mergeCells('A1:' . \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($this->data[0])) . '1'); // Fusionamos las celdas
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16); // Opcional, puedes ajustar el tamaño y estilo de fuente

               
                // Insertar una fila vacía entre el título y las cabeceras
                $sheet->insertNewRowBefore(2, 1); // Inserta una fila vacía antes de la fila 2 (que tiene las cabeceras)

                // Insertar las cabeceras en la fila 2 (después de la fila vacía)
                $headings = $this->headings();
                foreach ($headings as $index => $heading) {
                    $sheet->setCellValueByColumnAndRow($index + 1, 2, $heading); // Establece cada encabezado
                }
                // Aplicar el mismo estilo (negrita y tamaño) a toda la fila de cabecera (fila 2)
                $sheet->getStyle('A2:' . \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($this->data[0])) . '2')
                ->getFont()->setBold(true)->setSize(12); // Estilo para todas las celdas de la fila de cabecera
            },
        ];
    }
}
