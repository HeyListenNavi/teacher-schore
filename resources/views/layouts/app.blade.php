<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TeacherScore | Tu futuro académico</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .glassdoor-green { color: #00a264; }
        .bg-glassdoor-green { background-color: #00a264; }
        .hover-text-green:hover { color: #00a264; }
    </style>
    @livewireStyles
</head>
<body class="bg-[#fafafa] min-h-screen antialiased text-gray-800">

    <nav class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-200 h-16 flex items-center justify-between px-4 lg:px-8">
        
        <!-- LOGO SOLO TEXTO (Estilo Glassdoor) -->
        <a href="{{ route('home') }}" class="flex items-center group h-full">
            <span class="text-2xl font-extrabold tracking-tighter text-gray-900 group-hover:opacity-90 transition-opacity">
                <span class="glassdoor-green">Teacher</span>Score
            </span>
        </a>

        <!-- Botones de Acción -->
        <div class="flex items-center space-x-4">
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-600 hover:text-gray-900 font-bold text-sm">Cerrar Sesión</button>
                </form>
                
                <div class="h-8 w-8 rounded-full bg-glassdoor-green text-white flex items-center justify-center font-bold text-sm">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            @else
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 font-bold text-sm transition-colors">Entrar</a>
                <!-- Botón 'Regístrate' con estilo sólido -->
                <a href="{{ route('register') }}" class="bg-glassdoor-green text-white py-2 px-5 rounded-md font-bold text-sm hover:bg-[#008552] transition-colors shadow-sm">
                    Regístrate
                </a>
            @endauth
        </div>
    </nav>
    
    <main class="pt-16">
        @yield('content')
    </main>

    @livewireScripts
</body>
</html>