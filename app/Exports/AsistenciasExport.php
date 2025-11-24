<?php

namespace App\Exports;

use App\Models\Asistencia;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AsistenciasExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Asistencia::with('matricula')->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Estudiante',
            'Cédula',
            'Tipo Matrícula',
            'Fecha',
            'Asistió',
            'Observaciones',
            'Fecha Registro'
        ];
    }

    public function map($asistencia): array
    {
        return [
            $asistencia->matricula->nombre_estudiante,
            $asistencia->matricula->cedula,
            $asistencia->matricula->tipo_matricula,
            $asistencia->fecha->format('d/m/Y'),
            $asistencia->asistio == 'si' ? 'Sí' : 'No',
            $asistencia->observaciones,
            $asistencia->created_at->format('d/m/Y H:i'),
        ];
    }
}
