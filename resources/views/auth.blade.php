<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Académica</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-slate-900 to-purple-900 min-h-screen flex items-center justify-center p-5">

<div class="max-w-5xl w-full flex rounded-3xl overflow-hidden shadow-2xl">

    <!-- Panel izquierdo -->
    <div class="flex-1 bg-gradient-to-br from-purple-800 to-blue-900 text-white p-16 flex flex-col justify-center items-center text-center">
        <h1 class="text-5xl font-bold mb-6">Sistema de Gestión Académica</h1>
        <p class="text-xl mb-10 opacity-90">Plataforma Académica</p>
        <div class="w-40 h-40 bg-white/20 rounded-full flex items-center justify-center mb-10 backdrop-blur-sm border border-white/30 shadow-lg">
            <i class="fas fa-graduation-cap text-white text-6xl"></i>
        </div>
        <div class="flex gap-3">
            <div class="w-3 h-3 bg-white rounded-full"></div>
            <div class="w-3 h-3 bg-white/40 rounded-full"></div>
            <div class="w-3 h-3 bg-white/20 rounded-full"></div>
        </div>
    </div>

    <!-- Panel derecho -->
    <div class="flex-1 bg-gray-900 p-16 text-white flex flex-col justify-center">
        <div class="relative h-[500px]">

            <!-- Login -->
            <div id="loginForm" class="absolute w-full top-1/2 -translate-y-1/2 transition-all duration-300 opacity-100">
                <h2 class="text-4xl font-bold text-center mb-4">Bienvenido</h2>
                <p class="text-gray-400 text-center mb-8 text-lg">Iniciar sesión</p>

                <!-- Mensajes -->
                @if(session('success'))
                    <p class="text-green-500 text-center mb-4">{{ session('success') }}</p>
                @endif

                @if($errors->any() && session('login'))
                    <div class="mb-4 text-red-500 text-center">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-gray-500 text-xl"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full pl-14 pr-5 py-4 bg-gray-800 border border-gray-700 rounded-2xl text-white focus:outline-none focus:ring-2 focus:ring-purple-500 text-lg"
                               placeholder="Correo electrónico">
                    </div>

                    <div class="relative">
                        <i class="fas fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-gray-500 text-xl"></i>
                        <input type="password" name="password" required
                               class="w-full pl-14 pr-5 py-4 bg-gray-800 border border-gray-700 rounded-2xl text-white focus:outline-none focus:ring-2 focus:ring-purple-500 text-lg"
                               placeholder="Contraseña">
                    </div>

                    <button type="submit"
                            class="w-full bg-gradient-to-r from-purple-600 to-blue-600 text-white py-4 rounded-2xl font-semibold text-lg hover:shadow-lg transition-all duration-200">
                        Iniciar Sesión
                    </button>
                </form>

                <div class="flex items-center my-8">
                    <div class="flex-1 border-t border-gray-700"></div>
                    <span class="px-4 text-gray-500 text-base">o</span>
                    <div class="flex-1 border-t border-gray-700"></div>
                </div>

                <a href="{{ route('google.login') }}"
                   class="w-full inline-flex items-center justify-center bg-white text-gray-800 py-4 rounded-2xl border border-gray-300 font-semibold text-lg gap-4 hover:bg-gray-50 transition-all duration-200">
                    <svg class="w-6 h-6" viewBox="0 0 24 24">
                        <path fill="#4285F4"
                              d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853"
                              d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05"
                              d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335"
                              d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    Continuar con Google
                </a>

                <p class="text-center mt-8 text-gray-400 text-base">
                    ¿No tienes cuenta?
                    <span onclick="mostrarRegistro()"
                          class="text-purple-500 font-semibold cursor-pointer hover:text-purple-400 ml-2">
                        Regístrate
                    </span>
                </p>
            </div>

            <!-- Registro -->
            <div id="registerForm" class="absolute w-full top-1/2 -translate-y-1/2 transition-all duration-300 opacity-0 pointer-events-none">
                <h2 class="text-4xl font-bold text-center mb-4">Crear Cuenta</h2>
                <p class="text-gray-400 text-center mb-8 text-lg">Únete a nuestra plataforma</p>

                @if ($errors->any() && session('register'))
                    <div class="mb-4 text-red-500 text-center">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.submit') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="relative">
                        <i class="fas fa-user absolute left-5 top-1/2 -translate-y-1/2 text-gray-500 text-xl"></i>
                        <input type="text" name="nombre" value="{{ old('nombre') }}" required
                               class="w-full pl-14 pr-5 py-4 bg-gray-800 border border-gray-700 rounded-2xl text-white focus:outline-none focus:ring-2 focus:ring-purple-500 text-lg"
                               placeholder="Nombre completo">
                    </div>

                    <div class="relative">
                        <i class="fas fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-gray-500 text-xl"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full pl-14 pr-5 py-4 bg-gray-800 border border-gray-700 rounded-2xl text-white focus:outline-none focus:ring-2 focus:ring-purple-500 text-lg"
                               placeholder="Correo electrónico">
                    </div>

                    <div class="relative">
                        <i class="fas fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-gray-500 text-xl"></i>
                        <input type="password" name="password" required
                               class="w-full pl-14 pr-5 py-4 bg-gray-800 border border-gray-700 rounded-2xl text-white focus:outline-none focus:ring-2 focus:ring-purple-500 text-lg"
                               placeholder="Contraseña">
                    </div>

                    <div class="relative">
                        <i class="fas fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-gray-500 text-xl"></i>
                        <input type="password" name="password_confirmation" required
                               class="w-full pl-14 pr-5 py-4 bg-gray-800 border border-gray-700 rounded-2xl text-white focus:outline-none focus:ring-2 focus:ring-purple-500 text-lg"
                               placeholder="Confirmar contraseña">
                    </div>

                    <button type="submit"
                            class="w-full bg-gradient-to-r from-purple-600 to-blue-600 text-white py-4 rounded-2xl font-semibold text-lg hover:shadow-lg transition-all duration-200">
                        Crear Cuenta
                    </button>
                </form>

                <p class="text-center mt-8 text-gray-400 text-base">
                    ¿Ya tienes cuenta?
                    <span onclick="mostrarLogin()"
                          class="text-purple-500 font-semibold cursor-pointer hover:text-purple-400 ml-2">
                        Inicia sesión
                    </span>
                </p>
            </div>

        </div>
    </div>
</div>

<script>
    function mostrarRegistro() {
        document.getElementById('loginForm').classList.add('opacity-0', 'pointer-events-none');
        document.getElementById('loginForm').classList.remove('opacity-100');
        document.getElementById('registerForm').classList.remove('opacity-0', 'pointer-events-none');
        document.getElementById('registerForm').classList.add('opacity-100');
    }

    function mostrarLogin() {
        document.getElementById('registerForm').classList.add('opacity-0', 'pointer-events-none');
        document.getElementById('registerForm').classList.remove('opacity-100');
        document.getElementById('loginForm').classList.remove('opacity-0', 'pointer-events-none');
        document.getElementById('loginForm').classList.add('opacity-100');
    }
</script>

</body>
</html>
