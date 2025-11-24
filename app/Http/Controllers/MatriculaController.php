<?php

namespace App\Http\Controllers;

use App\Models\Matricula;
use App\Models\Asistencia;
use Illuminate\Http\Request;
use App\Exports\MatriculasExport;
use App\Exports\AsistenciasExport;
use Maatwebsite\Excel\Facades\Excel;

class MatriculaController extends Controller
{
    public function index()
    {
        $matriculasUniversidad = Matricula::where('tipo_matricula', 'universidad')->get();
        $matriculasSecundaria = Matricula::where('tipo_matricula', 'secundaria')->get();
        $matriculas = Matricula::all(); // Para el select de asistencias
        $asistencias = Asistencia::with('matricula')->latest()->get(); // Para la lista de asistencias

        return view('dashboard', compact(
            'matriculasUniversidad',
            'matriculasSecundaria',
            'matriculas',
            'asistencias'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo_matricula' => 'required|string',
            'nombre_estudiante' => 'required|string|max:255',
            'cedula' => 'required|string|max:50',
        ]);

        Matricula::create($request->all());

        return redirect()->route('dashboard')->with('success', 'Matrícula creada exitosamente');
    }

    public function edit($id)
    {
        $matricula = Matricula::findOrFail($id);

        if (request()->expectsJson()) {
            return response()->json($matricula);
        }

        $matriculasUniversidad = Matricula::where('tipo_matricula', 'universidad')->get();
        $matriculasSecundaria = Matricula::where('tipo_matricula', 'secundaria')->get();
        $matriculas = Matricula::all();
        $asistencias = Asistencia::with('matricula')->latest()->get();

        return view('dashboard', compact(
            'matricula',
            'matriculasUniversidad',
            'matriculasSecundaria',
            'matriculas',
            'asistencias'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_estudiante' => 'required|string|max:255',
            'cedula' => 'required|string|max:50',
        ]);

        $matricula = Matricula::findOrFail($id);
        $matricula->update($request->all());

        return redirect()->route('dashboard')->with('success', 'Matrícula actualizada exitosamente');
    }

    public function destroy($id)
    {
        $matricula = Matricula::findOrFail($id);
        $matricula->delete();

        return redirect()->route('dashboard')->with('success', 'Matrícula eliminada exitosamente');
    }

    public function show($id)
    {
        $matricula = Matricula::findOrFail($id);
        return response()->json($matricula);
    }

    // MÉTODOS PARA ASISTENCIAS
    public function storeAsistencia(Request $request)
    {
        $request->validate([
            'matricula_id' => 'required|exists:matriculas,id',
            'fecha' => 'required|date',
            'asistio' => 'required|in:si,no',
        ]);

        // Verificar si ya existe registro para evitar duplicados
        $existente = Asistencia::where('matricula_id', $request->matricula_id)
            ->where('fecha', $request->fecha)
            ->first();

        if ($existente) {
            return redirect()->route('dashboard')->with('error', 'Ya existe un registro de asistencia para esta fecha y estudiante.');
        }

        Asistencia::create($request->all());

        return redirect()->route('dashboard')->with('success', 'Asistencia registrada exitosamente');
    }

    public function destroyAsistencia($id)
    {
        $asistencia = Asistencia::findOrFail($id);
        $asistencia->delete();

        return redirect()->route('dashboard')->with('success', 'Asistencia eliminada exitosamente');
    }

    // MÉTODOS PARA EXPORTAR
    public function exportarAsistenciasExcel()
    {
        $fecha = now()->format('Y-m-d_H-i');
        return Excel::download(new AsistenciasExport(), "asistencias_{$fecha}.xlsx");
    }

    public function exportarExcel($tipo = null)
    {
        $nombreArchivo = $this->generarNombreArchivo($tipo);
        return Excel::download(new MatriculasExport($tipo), $nombreArchivo);
    }

    private function generarNombreArchivo($tipo)
    {
        $fecha = now()->format('Y-m-d_H-i');

        switch ($tipo) {
            case 'universidad':
                return "matriculas_universitarias_{$fecha}.xlsx";
            case 'secundaria':
                return "matriculas_secundaria_{$fecha}.xlsx";
            default:
                return "todas_las_matriculas_{$fecha}.xlsx";
        }
    }
}
