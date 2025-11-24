<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo_matricula',
        'nombre_estudiante',
        'cedula',
        'nivel',
        'facultad',
        'carrera',
        'modalidad',
        'tipo_matricula_detalle',
        'estado_matricula',
        'telefono',
        'email',
        'tutor_nombre',
        'tutor_cedula',
        'tutor_relacion',
        'tutor_telefono',
        'tutor_trabajo',
        'nacionalidad',
        'codigo_alumno',
        'grado',
        'seccion',
        'periodo_lectivo',
        'direccion',
        'municipio'
    ];

    // AGREGAR ESTA FUNCIÓN PARA LA RELACIÓN CON ASISTENCIAS
    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }
}
