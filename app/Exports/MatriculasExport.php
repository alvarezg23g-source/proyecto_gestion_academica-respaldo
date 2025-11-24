<?php

namespace App\Exports;

use App\Models\Matricula;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MatriculasExport implements FromCollection, WithHeadings, WithMapping
{
    protected $tipo;

    public function __construct($tipo = null)
    {
        $this->tipo = $tipo;
    }

    public function collection()
    {
        $query = Matricula::query();

        if ($this->tipo) {
            $query->where('tipo_matricula', $this->tipo);
        }

        return $query->get();
    }

    public function headings(): array
    {
        if ($this->tipo === 'universidad') {
            return [
                'Nombre del Estudiante',
                'Cédula',
                'Nivel',
                'Facultad',
                'Carrera',
                'Modalidad',
                'Tipo de Matrícula',
                'Estado',
                'Teléfono',
                'Email',
                'Tutor',
                'Cédula Tutor',
                'Relación',
                'Teléfono Tutor',
                'Lugar de Trabajo Tutor'
            ];
        } elseif ($this->tipo === 'secundaria') {
            return [
                'Nombre del Estudiante',
                'Cédula',
                'Nacionalidad',
                'Código Alumno',
                'Grado',
                'Sección',
                'Periodo Lectivo',
                'Tipo de Matrícula',
                'Dirección',
                'Municipio',
                'Teléfono',
                'Tutor',
                'Cédula Tutor',
                'Relación',
                'Teléfono Tutor',
                'Lugar de Trabajo Tutor'
            ];
        } else {
            return [
                'Tipo Matrícula',
                'Nombre del Estudiante',
                'Cédula',
                'Nivel/Grado',
                'Facultad/Sección',
                'Carrera/Periodo',
                'Modalidad',
                'Tipo de Matrícula',
                'Estado',
                'Teléfono',
                'Email',
                'Tutor',
                'Teléfono Tutor'
            ];
        }
    }

    public function map($matricula): array
    {
        if ($this->tipo === 'universidad') {
            return [
                $matricula->nombre_estudiante,
                $matricula->cedula,
                $matricula->nivel,
                $matricula->facultad,
                $matricula->carrera,
                $matricula->modalidad,
                $matricula->tipo_matricula_detalle,
                $matricula->estado_matricula,
                $matricula->telefono,
                $matricula->email,
                $matricula->tutor_nombre,
                $matricula->tutor_cedula,
                $matricula->tutor_relacion,
                $matricula->tutor_telefono,
                $matricula->tutor_trabajo
            ];
        } elseif ($this->tipo === 'secundaria') {
            return [
                $matricula->nombre_estudiante,
                $matricula->cedula,
                $matricula->nacionalidad,
                $matricula->codigo_alumno,
                $matricula->grado,
                $matricula->seccion,
                $matricula->periodo_lectivo,
                $matricula->tipo_matricula_detalle,
                $matricula->direccion,
                $matricula->municipio,
                $matricula->telefono,
                $matricula->tutor_nombre,
                $matricula->tutor_cedula,
                $matricula->tutor_relacion,
                $matricula->tutor_telefono,
                $matricula->tutor_trabajo
            ];
        } else {
            return [
                $matricula->tipo_matricula,
                $matricula->nombre_estudiante,
                $matricula->cedula,
                $matricula->tipo_matricula === 'universidad' ? $matricula->nivel : $matricula->grado,
                $matricula->tipo_matricula === 'universidad' ? $matricula->facultad : $matricula->seccion,
                $matricula->tipo_matricula === 'universidad' ? $matricula->carrera : $matricula->periodo_lectivo,
                $matricula->modalidad,
                $matricula->tipo_matricula_detalle,
                $matricula->estado_matricula,
                $matricula->telefono,
                $matricula->email,
                $matricula->tutor_nombre,
                $matricula->tutor_telefono
            ];
        }
    }
}
