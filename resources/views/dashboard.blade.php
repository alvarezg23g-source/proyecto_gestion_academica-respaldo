<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestión Académica</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        .card {
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            border-radius: 12px;
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }
        .header-gradient {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        }
        .module-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }
    </style>
</head>
<body class="min-h-screen">

<!-- Header -->
<header class="header-gradient shadow-lg">
    <div class="container mx-auto px-4 py-4">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-indigo-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-white">Gestión Académica</h1>
                        <p class="text-indigo-100 text-sm">Panel de administración</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="hidden md:flex items-center space-x-2 bg-white/10 px-3 py-1 rounded-lg">
                    <i class="fas fa-user-circle text-white"></i>
                    <span class="text-white text-sm">{{ Auth::user()->name }}</span>
                </div>

                <form id="logoutForm" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-white/20 text-white px-4 py-2 rounded-lg hover:bg-white/30 transition flex items-center gap-2">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="hidden sm:inline">Cerrar sesión</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<!-- Main Content -->
<div class="p-6">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Bienvenido, {{ Auth::user()->name }}</h1>
        <p class="text-gray-600">Gestiona todas las actividades académicas desde un solo lugar</p>
    </div>

    <!-- Gestión de Matrículas -->
    <div class="bg-white shadow-xl rounded-2xl p-6 card max-w-4xl mx-auto">
        <div class="module-icon bg-indigo-100 text-indigo-600 mb-4">
            <i class="fas fa-clipboard-list text-2xl"></i>
        </div>
        <h2 class="font-bold text-2xl text-gray-800 mb-6 text-center">Gestión de Matrículas</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <button id="btnUniversidad" class="bg-indigo-500 text-white rounded-2xl p-6 flex flex-col items-center justify-center shadow-lg hover:shadow-2xl hover:bg-indigo-600 transition">
                <i class="fas fa-university text-4xl mb-3"></i>
                <span class="font-semibold">Matrícula Universidad</span>
            </button>
            <button id="btnSecundaria" class="bg-green-500 text-white rounded-2xl p-6 flex flex-col items-center justify-center shadow-lg hover:shadow-2xl hover:bg-green-600 transition">
                <i class="fas fa-school text-4xl mb-3"></i>
                <span class="font-semibold">Matrícula Secundaria</span>
            </button>
            <button id="btnVerMatriculas" class="bg-purple-500 text-white rounded-2xl p-6 flex flex-col items-center justify-center shadow-lg hover:shadow-2xl hover:bg-purple-600 transition">
                <i class="fas fa-eye text-4xl mb-3"></i>
                <span class="font-semibold">Ver Matrículas</span>
            </button>
        </div>
    </div>
</div>


<!-- Modal Crear/Editar Matrículas -->
<div id="modalMatricula" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-2xl w-11/12 max-w-5xl p-6 relative overflow-y-auto max-h-[90vh]">
        <button id="closeModal" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700">
            <i class="fas fa-times text-xl"></i>
        </button>

        <div class="flex mb-6 border-b border-gray-200">
            <button id="tabUni" class="px-6 py-2 font-semibold text-indigo-600 border-b-4 border-indigo-600">Universidad</button>
            <button id="tabSec" class="px-6 py-2 font-semibold text-gray-500 border-b-4 border-transparent hover:text-green-600">Secundaria</button>
        </div>

        <!-- Universidad -->
        <div id="contentUni">
            <h2 class="text-2xl font-bold mb-4" id="tituloUni">Formulario Matrícula - Universitaria</h2>
            <form id="formUni" class="space-y-4" method="POST">
                @csrf
                <input type="hidden" name="_method" id="methodUni" value="POST">
                <input type="hidden" name="tipo_matricula" value="universidad">
                <input type="hidden" name="matricula_id" id="matricula_id_uni" value="">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-indigo-50 p-4 rounded-xl">
                    <input type="text" name="nombre_estudiante" id="uni_nombre_estudiante" placeholder="Nombre del Estudiante *" class="border p-2 rounded w-full" required>
                    <input type="text" name="cedula" id="uni_cedula" placeholder="Cédula *" class="border p-2 rounded w-full" required>
                    <input type="text" name="nivel" id="uni_nivel" placeholder="Nivel / Año *" class="border p-2 rounded w-full" required>

                    <select name="facultad" id="uni_facultad" class="border p-2 rounded w-full" required>
                        <option value="">Facultad *</option>
                        <option value="Facultad de Ciencias Médicas">Ciencias Médicas</option>
                        <option value="Facultad de Ciencias Jurídicas y Sociales">Ciencias Jurídicas</option>
                        <option value="Facultad de Ciencias Químicas">Ciencias Químicas</option>
                        <option value="Facultad de Ciencias y Tecnología">Ciencias y Tecnología</option>
                        <option value="Facultad de Educación y Humanidades">Educación y Humanidades</option>
                        <option value="Facultad de Ciencias Económicas y Empresariales">Ciencias Económicas</option>
                        <option value="Facultad de Ciencias Agrarias y Veterinaria">Ciencias Agrarias</option>
                    </select>

                    <select name="carrera" id="uni_carrera" class="border p-2 rounded w-full" required>
                        <option value="">Carrera *</option>
                        <option value="Medicina">Medicina</option>
                        <option value="Psicología">Psicología</option>
                        <option value="Bioanálisis Clínico">Bioanálisis Clínico</option>
                        <option value="Derecho">Derecho</option>
                        <option value="Ingeniería Civil">Ingeniería Civil</option>
                        <option value="Ingeniería en Sistemas de Información">Ingeniería en Sistemas</option>
                        <option value="Administración de Empresas">Administración de Empresas</option>
                        <option value="Contaduría Pública">Contaduría Pública</option>
                        <option value="Educación Especial">Educación Especial</option>
                        <option value="Comunicación Social">Comunicación Social</option>
                        <option value="Medicina Veterinaria">Medicina Veterinaria</option>
                        <option value="Agronegocios">Agronegocios</option>
                    </select>

                    <select name="modalidad" id="uni_modalidad" class="border p-2 rounded w-full" required>
                        <option value="">Modalidad *</option>
                        <option value="Regular">Regular</option>
                        <option value="Por Encuentro">Por Encuentro</option>
                    </select>

                    <select name="tipo_matricula_detalle" id="uni_tipo_matricula_detalle" class="border p-2 rounded w-full" required>
                        <option value="">Tipo Matrícula *</option>
                        <option value="Nuevo Ingreso">Nuevo Ingreso</option>
                        <option value="Reingreso">Reingreso</option>
                    </select>

                    <select name="estado_matricula" id="uni_estado_matricula" class="border p-2 rounded w-full" required>
                        <option value="">Estado *</option>
                        <option value="Activo">Activo</option>
                        <option value="Retirado">Retirado</option>
                        <option value="En Pausa">En Pausa</option>
                    </select>

                    <input type="tel" name="telefono" id="uni_telefono" placeholder="Teléfono" class="border p-2 rounded w-full">
                    <input type="email" name="email" id="uni_email" placeholder="Email" class="border p-2 rounded w-full">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <input type="text" name="tutor_nombre" id="uni_tutor_nombre" placeholder="Nombre Tutor" class="border p-2 rounded w-full">
                    <input type="text" name="tutor_cedula" id="uni_tutor_cedula" placeholder="Cédula Tutor" class="border p-2 rounded w-full">
                    <input type="text" name="tutor_relacion" id="uni_tutor_relacion" placeholder="Relación" class="border p-2 rounded w-full">
                    <input type="tel" name="tutor_telefono" id="uni_tutor_telefono" placeholder="Teléfono Tutor" class="border p-2 rounded w-full">
                    <input type="text" name="tutor_trabajo" id="uni_tutor_trabajo" placeholder="Lugar Trabajo" class="border p-2 rounded w-full">
                </div>

                <div class="flex gap-4 mt-6">
                    <button type="submit" class="bg-indigo-500 text-white py-3 px-6 rounded-xl hover:bg-indigo-600 transition">
                        <span id="btnTextoUni">Guardar Matrícula</span>
                    </button>
                    <button type="button" id="cancelarEdicionUni" class="bg-gray-500 text-white py-3 px-6 rounded-xl hover:bg-gray-600 transition hidden">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>

        <!-- Secundaria -->
        <div id="contentSec" class="hidden">
            <h2 class="text-2xl font-bold mb-4" id="tituloSec">Formulario Matrícula - Secundaria</h2>
            <form id="formSec" class="space-y-4" method="POST">
                @csrf
                <input type="hidden" name="_method" id="methodSec" value="POST">
                <input type="hidden" name="tipo_matricula" value="secundaria">
                <input type="hidden" name="matricula_id" id="matricula_id_sec" value="">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-green-50 p-4 rounded-xl">
                    <input type="text" name="nombre_estudiante" id="sec_nombre_estudiante" placeholder="Nombre Completo *" class="border p-2 rounded w-full" required>
                    <input type="text" name="cedula" id="sec_cedula" placeholder="Cédula *" class="border p-2 rounded w-full" required>
                    <input type="text" name="nacionalidad" id="sec_nacionalidad" placeholder="Nacionalidad" class="border p-2 rounded w-full">
                    <input type="text" name="codigo_alumno" id="sec_codigo_alumno" placeholder="Código Alumno" class="border p-2 rounded w-full">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <select name="grado" id="sec_grado" class="border p-2 rounded w-full" required>
                        <option value="">Grado *</option>
                        <option value="7">7°</option>
                        <option value="8">8°</option>
                        <option value="9">9°</option>
                        <option value="10">10°</option>
                        <option value="11">11°</option>
                    </select>
                    <input type="text" name="seccion" id="sec_seccion" placeholder="Sección *" class="border p-2 rounded w-full" required>
                    <input type="text" name="periodo_lectivo" id="sec_periodo_lectivo" placeholder="Período *" class="border p-2 rounded w-full" required>
                    <select name="tipo_matricula_detalle" id="sec_tipo_matricula_detalle" class="border p-2 rounded w-full" required>
                        <option value="">Tipo Matrícula *</option>
                        <option value="Nuevo Ingreso">Nuevo Ingreso</option>
                        <option value="Continuidad">Continuidad</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <input type="text" name="direccion" id="sec_direccion" placeholder="Dirección" class="border p-2 rounded w-full">
                    <input type="text" name="municipio" id="sec_municipio" placeholder="Municipio" class="border p-2 rounded w-full">
                    <input type="tel" name="telefono" id="sec_telefono" placeholder="Teléfono" class="border p-2 rounded w-full">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <input type="text" name="tutor_nombre" id="sec_tutor_nombre" placeholder="Nombre Tutor" class="border p-2 rounded w-full">
                    <input type="text" name="tutor_cedula" id="sec_tutor_cedula" placeholder="Cédula Tutor" class="border p-2 rounded w-full">
                    <input type="text" name="tutor_relacion" id="sec_tutor_relacion" placeholder="Relación" class="border p-2 rounded w-full">
                    <input type="tel" name="tutor_telefono" id="sec_tutor_telefono" placeholder="Teléfono Tutor" class="border p-2 rounded w-full">
                    <input type="text" name="tutor_trabajo" id="sec_tutor_trabajo" placeholder="Lugar Trabajo" class="border p-2 rounded w-full">
                </div>

                <div class="flex gap-4 mt-6">
                    <button type="submit" class="bg-green-500 text-white py-3 px-6 rounded-xl hover:bg-green-600 transition">
                        <span id="btnTextoSec">Guardar Matrícula</span>
                    </button>
                    <button type="button" id="cancelarEdicionSec" class="bg-gray-500 text-white py-3 px-6 rounded-xl hover:bg-gray-600 transition hidden">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ver Matrículas - CON TODOS LOS DATOS -->
<div id="modalVerMatriculas" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-40">
    <div class="bg-white rounded-2xl w-11/12 max-w-7xl p-6 relative overflow-y-auto max-h-[90vh] shadow-2xl">
        <button id="closeModalVer" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700">
            <i class="fas fa-times text-xl"></i>
        </button>

        <h2 class="text-2xl font-bold mb-6 text-center">Lista de Matrículas</h2>

        <div class="flex mb-6 border-b border-gray-200 justify-center space-x-4">
            <button id="tabVerUni" class="px-6 py-2 font-semibold text-indigo-600 border-b-4 border-indigo-600">Universidad</button>
            <button id="tabVerSec" class="px-6 py-2 font-semibold text-gray-500 border-b-4 border-transparent hover:text-green-600">Secundaria</button>
        </div>

        <!-- Universidad - CON TODOS LOS DATOS -->
        <div id="contentVerUni">
            @if($matriculasUniversidad->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200 rounded-lg text-sm">
                    <thead class="bg-indigo-50">
                        <tr>
                            <th class="py-3 px-3 border-b">Estudiante</th>
                            <th class="py-3 px-3 border-b">Cédula</th>
                            <th class="py-3 px-3 border-b">Facultad</th>
                            <th class="py-3 px-3 border-b">Carrera</th>
                            <th class="py-3 px-3 border-b">Nivel</th>
                            <th class="py-3 px-3 border-b">Modalidad</th>
                            <th class="py-3 px-3 border-b">Tipo Matrícula</th>
                            <th class="py-3 px-3 border-b">Estado</th>
                            <th class="py-3 px-3 border-b">Teléfono</th>
                            <th class="py-3 px-3 border-b">Email</th>
                            <th class="py-3 px-3 border-b">Tutor</th>
                            <th class="py-3 px-3 border-b">Teléfono Tutor</th>
                            <th class="py-3 px-3 border-b">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($matriculasUniversidad as $matricula)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4">{{ $matricula->nombre_estudiante }}</td>
                            <td class="py-3 px-4">{{ $matricula->cedula }}</td>
                            <td class="py-3 px-4">{{ $matricula->facultad }}</td>
                            <td class="py-3 px-4">{{ $matricula->carrera }}</td>
                            <td class="py-3 px-4">{{ $matricula->nivel }}</td>
                            <td class="py-3 px-4">{{ $matricula->modalidad }}</td>
                            <td class="py-3 px-4">{{ $matricula->tipo_matricula_detalle }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-1 rounded-full text-xs
                                    {{ $matricula->estado_matricula == 'Activo' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $matricula->estado_matricula == 'Retirado' ? 'bg-red-100 text-red-800' : '' }}
                                    {{ $matricula->estado_matricula == 'En Pausa' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                                    {{ $matricula->estado_matricula }}
                                </span>
                            </td>
                            <td class="py-3 px-4">{{ $matricula->telefono ?? 'N/A' }}</td>
                            <td class="py-3 px-4">{{ $matricula->email ?? 'N/A' }}</td>
                            <td class="py-3 px-4">{{ $matricula->tutor_nombre ?? 'N/A' }}</td>
                            <td class="py-3 px-4">{{ $matricula->tutor_telefono ?? 'N/A' }}</td>
                            <td class="py-3 px-4 flex gap-2">
                                <button class="text-blue-600 hover:text-blue-800 text-sm flex items-center gap-1 btn-editar" data-id="{{ $matricula->id }}">
                                    <i class="fas fa-edit text-xs"></i> Editar
                                </button>
                                <form action="{{ route('matriculas.destroy', $matricula->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm flex items-center gap-1" onclick="return confirm('¿Está seguro de eliminar esta matrícula?')">
                                        <i class="fas fa-trash text-xs"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-university text-4xl mb-4 text-gray-300"></i>
                <p>No hay matrículas universitarias registradas</p>
            </div>
            @endif
        </div>

        <!-- Secundaria - CON TODOS LOS DATOS -->
        <div id="contentVerSec" class="hidden">
            @if($matriculasSecundaria->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200 rounded-lg text-sm">
                    <thead class="bg-green-50">
                        <tr>
                            <th class="py-3 px-3 border-b">Estudiante</th>
                            <th class="py-3 px-3 border-b">Cédula</th>
                            <th class="py-3 px-3 border-b">Nacionalidad</th>
                            <th class="py-3 px-3 border-b">Código</th>
                            <th class="py-3 px-3 border-b">Grado</th>
                            <th class="py-3 px-3 border-b">Sección</th>
                            <th class="py-3 px-3 border-b">Periodo</th>
                            <th class="py-3 px-3 border-b">Tipo Matrícula</th>
                            <th class="py-3 px-3 border-b">Dirección</th>
                            <th class="py-3 px-3 border-b">Municipio</th>
                            <th class="py-3 px-3 border-b">Teléfono</th>
                            <th class="py-3 px-3 border-b">Tutor</th>
                            <th class="py-3 px-3 border-b">Relación</th>
                            <th class="py-3 px-3 border-b">Teléfono Tutor</th>
                            <th class="py-3 px-3 border-b">Trabajo Tutor</th>
                            <th class="py-3 px-3 border-b">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($matriculasSecundaria as $matricula)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4">{{ $matricula->nombre_estudiante }}</td>
                            <td class="py-3 px-4">{{ $matricula->cedula }}</td>
                            <td class="py-3 px-4">{{ $matricula->nacionalidad ?? 'N/A' }}</td>
                            <td class="py-3 px-4">{{ $matricula->codigo_alumno ?? 'N/A' }}</td>
                            <td class="py-3 px-4">{{ $matricula->grado }}</td>
                            <td class="py-3 px-4">{{ $matricula->seccion }}</td>
                            <td class="py-3 px-4">{{ $matricula->periodo_lectivo }}</td>
                            <td class="py-3 px-4">{{ $matricula->tipo_matricula_detalle }}</td>
                            <td class="py-3 px-4">{{ $matricula->direccion ?? 'N/A' }}</td>
                            <td class="py-3 px-4">{{ $matricula->municipio ?? 'N/A' }}</td>
                            <td class="py-3 px-4">{{ $matricula->telefono ?? 'N/A' }}</td>
                            <td class="py-3 px-4">{{ $matricula->tutor_nombre ?? 'N/A' }}</td>
                            <td class="py-3 px-4">{{ $matricula->tutor_relacion ?? 'N/A' }}</td>
                            <td class="py-3 px-4">{{ $matricula->tutor_telefono ?? 'N/A' }}</td>
                            <td class="py-3 px-4">{{ $matricula->tutor_trabajo ?? 'N/A' }}</td>
                            <td class="py-3 px-4 flex gap-2">
                                <button class="text-blue-600 hover:text-blue-800 text-sm flex items-center gap-1 btn-editar" data-id="{{ $matricula->id }}">
                                    <i class="fas fa-edit text-xs"></i> Editar
                                </button>
                                <form action="{{ route('matriculas.destroy', $matricula->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm flex items-center gap-1" onclick="return confirm('¿Está seguro de eliminar esta matrícula?')">
                                        <i class="fas fa-trash text-xs"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-school text-4xl mb-4 text-gray-300"></i>
                <p>No hay matrículas de secundaria registradas</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Mensajes -->
@if(session('success'))
<div id="successMessage" class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
</div>
@endif

@if($errors->any())
<div id="errorMessage" class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
    <i class="fas fa-exclamation-circle mr-2"></i> Hay errores en el formulario
</div>
@endif

<script>
// Configuración inicial
const modals = {
    matricula: document.getElementById('modalMatricula'),
    ver: document.getElementById('modalVerMatriculas')
};

const buttons = {
    uni: document.getElementById('btnUniversidad'),
    sec: document.getElementById('btnSecundaria'),
    ver: document.getElementById('btnVerMatriculas'),
    close: document.getElementById('closeModal'),
    closeVer: document.getElementById('closeModalVer')
};

// Funciones principales
function abrirModalCrear(tipo) {
    resetearModal();
    modals.matricula.classList.remove('hidden');
    if (tipo === 'uni') document.getElementById('tabUni').click();
    else document.getElementById('tabSec').click();
}

function cargarDatosEdicion(matricula) {
    // Cerrar modal de ver matrículas primero
    modals.ver.classList.add('hidden');

    modals.matricula.classList.remove('hidden');

    if (matricula.tipo_matricula === 'universidad') {
        document.getElementById('tabUni').click();
        document.getElementById('tituloUni').textContent = 'Editar Matrícula - Universitaria';
        document.getElementById('btnTextoUni').textContent = 'Actualizar Matrícula';
        document.getElementById('formUni').action = `/matriculas/${matricula.id}`;
        document.getElementById('methodUni').value = 'PUT';
        document.getElementById('matricula_id_uni').value = matricula.id;
        document.getElementById('cancelarEdicionUni').classList.remove('hidden');

        // Llenar campos
        const campos = ['nombre_estudiante', 'cedula', 'nivel', 'facultad', 'carrera', 'modalidad',
                       'tipo_matricula_detalle', 'estado_matricula', 'telefono', 'email',
                       'tutor_nombre', 'tutor_cedula', 'tutor_relacion', 'tutor_telefono', 'tutor_trabajo'];
        campos.forEach(campo => {
            const element = document.getElementById(`uni_${campo}`);
            if (element) element.value = matricula[campo] || '';
        });
    } else {
        document.getElementById('tabSec').click();
        document.getElementById('tituloSec').textContent = 'Editar Matrícula - Secundaria';
        document.getElementById('btnTextoSec').textContent = 'Actualizar Matrícula';
        document.getElementById('formSec').action = `/matriculas/${matricula.id}`;
        document.getElementById('methodSec').value = 'PUT';
        document.getElementById('matricula_id_sec').value = matricula.id;
        document.getElementById('cancelarEdicionSec').classList.remove('hidden');

        // Llenar campos
        const campos = ['nombre_estudiante', 'cedula', 'nacionalidad', 'codigo_alumno', 'grado',
                       'seccion', 'periodo_lectivo', 'tipo_matricula_detalle', 'direccion',
                       'municipio', 'telefono', 'tutor_nombre', 'tutor_cedula', 'tutor_relacion',
                       'tutor_telefono', 'tutor_trabajo'];
        campos.forEach(campo => {
            const element = document.getElementById(`sec_${campo}`);
            if (element) element.value = matricula[campo] || '';
        });
    }
}

function resetearModal() {
    document.getElementById('formUni').reset();
    document.getElementById('formSec').reset();
    document.getElementById('tituloUni').textContent = 'Formulario Matrícula - Universitaria';
    document.getElementById('tituloSec').textContent = 'Formulario Matrícula - Secundaria';
    document.getElementById('btnTextoUni').textContent = 'Guardar Matrícula';
    document.getElementById('btnTextoSec').textContent = 'Guardar Matrícula';
    document.getElementById('formUni').action = "{{ route('matriculas.store') }}";
    document.getElementById('formSec').action = "{{ route('matriculas.store') }}";
    document.getElementById('methodUni').value = 'POST';
    document.getElementById('methodSec').value = 'POST';
    document.getElementById('matricula_id_uni').value = '';
    document.getElementById('matricula_id_sec').value = '';
    document.getElementById('cancelarEdicionUni').classList.add('hidden');
    document.getElementById('cancelarEdicionSec').classList.add('hidden');
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    // Botones principales
    buttons.uni.addEventListener('click', () => abrirModalCrear('uni'));
    buttons.sec.addEventListener('click', () => abrirModalCrear('sec'));
    buttons.ver.addEventListener('click', () => modals.ver.classList.remove('hidden'));

    // Cerrar modales
    buttons.close.addEventListener('click', () => {
        resetearModal();
        modals.matricula.classList.add('hidden');
    });
    buttons.closeVer.addEventListener('click', () => modals.ver.classList.add('hidden'));

    // Pestañas
    document.getElementById('tabUni').addEventListener('click', () => cambiarPestana('uni'));
    document.getElementById('tabSec').addEventListener('click', () => cambiarPestana('sec'));
    document.getElementById('tabVerUni').addEventListener('click', () => cambiarPestanaVer('uni'));
    document.getElementById('tabVerSec').addEventListener('click', () => cambiarPestanaVer('sec'));

    // Botones cancelar
    document.getElementById('cancelarEdicionUni').addEventListener('click', () => {
        resetearModal();
        modals.matricula.classList.add('hidden');
    });
    document.getElementById('cancelarEdicionSec').addEventListener('click', () => {
        resetearModal();
        modals.matricula.classList.add('hidden');
    });

    // Editar desde tabla
    document.addEventListener('click', (e) => {
        if (e.target.closest('.btn-editar')) {
            e.preventDefault();
            const btn = e.target.closest('.btn-editar');
            const id = btn.getAttribute('data-id');

            fetch(`/matriculas/${id}`)
                .then(r => r.json())
                .then(data => cargarDatosEdicion(data))
                .catch(err => {
                    console.error('Error:', err);
                    window.location.href = `/matriculas/${id}/edit`;
                });
        }
    });

    // Cerrar al hacer clic fuera
    window.addEventListener('click', (e) => {
        if (e.target === modals.matricula) {
            resetearModal();
            modals.matricula.classList.add('hidden');
        }
        if (e.target === modals.ver) modals.ver.classList.add('hidden');
    });

    // Auto-ocultar mensajes
    setTimeout(() => {
        document.querySelectorAll('#successMessage, #errorMessage').forEach(msg => msg?.remove());
    }, 5000);
});

// Funciones auxiliares
function cambiarPestana(tipo) {
    document.getElementById('contentUni').classList.toggle('hidden', tipo !== 'uni');
    document.getElementById('contentSec').classList.toggle('hidden', tipo !== 'sec');

    const tabUni = document.getElementById('tabUni');
    const tabSec = document.getElementById('tabSec');

    if (tipo === 'uni') {
        tabUni.classList.add('text-indigo-600', 'border-b-4', 'border-indigo-600');
        tabUni.classList.remove('text-gray-500', 'border-transparent');
        tabSec.classList.add('text-gray-500', 'border-transparent');
        tabSec.classList.remove('text-green-600', 'border-b-4', 'border-green-600');
    } else {
        tabSec.classList.add('text-green-600', 'border-b-4', 'border-green-600');
        tabSec.classList.remove('text-gray-500', 'border-transparent');
        tabUni.classList.add('text-gray-500', 'border-transparent');
        tabUni.classList.remove('text-indigo-600', 'border-b-4', 'border-indigo-600');
    }
}

function cambiarPestanaVer(tipo) {
    document.getElementById('contentVerUni').classList.toggle('hidden', tipo !== 'uni');
    document.getElementById('contentVerSec').classList.toggle('hidden', tipo !== 'sec');

    const tabVerUni = document.getElementById('tabVerUni');
    const tabVerSec = document.getElementById('tabVerSec');

    if (tipo === 'uni') {
        tabVerUni.classList.add('text-indigo-600', 'border-b-4', 'border-indigo-600');
        tabVerUni.classList.remove('text-gray-500', 'border-transparent');
        tabVerSec.classList.add('text-gray-500', 'border-transparent');
        tabVerSec.classList.remove('text-green-600', 'border-b-4', 'border-green-600');
    } else {
        tabVerSec.classList.add('text-green-600', 'border-b-4', 'border-green-600');
        tabVerSec.classList.remove('text-gray-500', 'border-transparent');
        tabVerUni.classList.add('text-gray-500', 'border-transparent');
        tabVerUni.classList.remove('text-indigo-600', 'border-b-4', 'border-indigo-600');
    }
}
</script>

</body>
</html>



<!-- NUEVA SECCIÓN SEPARADA: Exportar Matrículas -->
<div class="bg-white shadow-xl rounded-2xl p-6 card max-w-4xl mx-auto mt-6">
    <div class="module-icon bg-blue-100 text-blue-600 mb-4">
        <i class="fas fa-file-excel text-2xl"></i>
    </div>
    <h2 class="font-bold text-2xl text-gray-800 mb-6 text-center">Exportar Matrículas</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('matriculas.exportar.excel', 'universidad') }}"
           class="bg-blue-500 text-white rounded-2xl p-6 flex flex-col items-center justify-center shadow-lg hover:shadow-2xl hover:bg-blue-600 transition">
            <i class="fas fa-university text-4xl mb-3"></i>
            <span class="font-semibold text-center">Exportar Universidad<br><small class="font-normal">(Excel)</small></span>
        </a>

        <a href="{{ route('matriculas.exportar.excel', 'secundaria') }}"
           class="bg-teal-500 text-white rounded-2xl p-6 flex flex-col items-center justify-center shadow-lg hover:shadow-2xl hover:bg-teal-600 transition">
            <i class="fas fa-school text-4xl mb-3"></i>
            <span class="font-semibold text-center">Exportar Secundaria<br><small class="font-normal">(Excel)</small></span>
        </a>

        <a href="{{ route('matriculas.exportar.excel') }}"
           class="bg-orange-500 text-white rounded-2xl p-6 flex flex-col items-center justify-center shadow-lg hover:shadow-2xl hover:bg-orange-600 transition">
            <i class="fas fa-layer-group text-4xl mb-3"></i>
            <span class="font-semibold text-center">Exportar Todas<br><small class="font-normal">(Excel)</small></span>
        </a>
    </div>
</div>












<!-- Sección de Gestión de Asistencia -->
<div class="bg-white shadow-xl rounded-2xl p-6 card max-w-6xl mx-auto mt-6">
    <div class="module-icon bg-purple-100 text-purple-600 mb-4">
        <i class="fas fa-clipboard-check text-2xl"></i>
    </div>
    <h2 class="font-bold text-2xl text-gray-800 mb-6 text-center">Gestión de Asistencia</h2>

    <!-- Botón de Exportar -->
    <div class="flex justify-center mb-6">
        <a href="{{ route('asistencias.exportar.excel') }}"
           class="bg-green-500 text-white rounded-xl px-6 py-3 flex items-center gap-2 shadow-lg hover:shadow-xl hover:bg-green-600 transition">
            <i class="fas fa-file-excel"></i>
            Exportar Asistencias a Excel
        </a>
    </div>

    <!-- Formulario de Registro -->
    <div class="bg-gradient-to-r from-purple-50 to-indigo-50 rounded-2xl p-6 mb-6 border border-purple-100">
        <h3 class="font-bold text-lg text-purple-800 mb-4 flex items-center gap-2">
            <i class="fas fa-plus-circle"></i>
            Registro de Asistencia Diaria
        </h3>

        <form action="{{ route('asistencias.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Estudiante *</label>
                    <select name="matricula_id" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                        <option value="">Seleccionar estudiante</option>
                        @foreach($matriculas as $matricula)
                            <option value="{{ $matricula->id }}">
                                {{ $matricula->nombre_estudiante }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fecha *</label>
                    <input type="date" name="fecha" value="{{ date('Y-m-d') }}"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Asistió *</label>
                    <select name="asistio" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                        <option value="si">✅ Sí</option>
                        <option value="no">❌ No</option>
                    </select>
                </div>

                <div>
                    <button type="submit"
                            class="w-full bg-purple-500 text-white rounded-xl px-6 py-3 hover:bg-purple-600 transition flex items-center justify-center gap-2 font-semibold">
                        <i class="fas fa-save"></i>
                        Registrar
                    </button>
                </div>
            </div>

            <!-- Observaciones en fila separada -->
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Observaciones (Opcional)</label>
                <input type="text" name="observaciones" placeholder="Ingrese observaciones adicionales..."
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>
        </form>
    </div>

    <!-- Alertas -->
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
        <div class="flex items-center gap-3 text-green-800">
            <i class="fas fa-check-circle text-green-500"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
        <div class="flex items-center gap-3 text-red-800">
            <i class="fas fa-exclamation-triangle text-red-500"></i>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    </div>
    @endif

    <!-- Historial de Asistencias -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-purple-500 to-indigo-500 px-6 py-4">
            <h3 class="font-bold text-lg text-white flex items-center gap-2">
                <i class="fas fa-history"></i>
                Historial de Asistencias
            </h3>
        </div>

        <div class="p-6">
            @if($asistencias->count() > 0)
            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider w-1/4">Estudiante</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Cédula</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Fecha</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Asistió</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider w-1/4">Observaciones</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($asistencias as $asistencia)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-normal text-sm font-medium text-gray-900">
                                <div class="font-semibold text-gray-800">{{ $asistencia->matricula->nombre_estudiante }}</div>
                                <div class="text-xs text-gray-500 mt-1">{{ $asistencia->matricula->tipo_matricula }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $asistencia->matricula->cedula }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                <span class="font-medium">{{ $asistencia->fecha->format('d/m/Y') }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($asistencia->asistio == 'si')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                        <i class="fas fa-check"></i>
                                        Presente
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200">
                                        <i class="fas fa-times"></i>
                                        Ausente
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <div class="max-w-xs">
                                    @if($asistencia->observaciones)
                                        <span class="text-gray-700 bg-gray-50 px-2 py-1 rounded">{{ $asistencia->observaciones }}</span>
                                    @else
                                        <span class="text-gray-400 italic">Sin observaciones</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <form action="{{ route('asistencias.destroy', $asistencia->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('¿Eliminar este registro de asistencia?')"
                                            class="inline-flex items-center gap-2 px-3 py-2 border border-red-300 rounded-lg text-red-600 hover:bg-red-50 hover:border-red-400 transition">
                                        <i class="fas fa-trash text-xs"></i>
                                        <span class="text-xs">Eliminar</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-12">
                <div class="mx-auto w-24 h-24 bg-purple-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-clipboard-list text-purple-500 text-3xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-700 mb-2">No hay registros de asistencia</h4>
                <p class="text-gray-500">Comienza registrando la primera asistencia usando el formulario superior.</p>
            </div>
            @endif
        </div>
    </div>
</div>




