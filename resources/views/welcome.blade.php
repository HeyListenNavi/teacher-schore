@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex flex-col items-center justify-center px-4 relative overflow-hidden">
    
    <div class="w-full max-w-4xl mx-auto text-center flex flex-col items-center mb-10 relative z-10">

        <!-- TÍTULO MINIMALISTA CENTRAL -->
        <h1 class="text-7xl md:text-8xl font-extrabold tracking-tighter text-gray-900 mb-2">
            <span class="text-[#00a264]">Teacher</span>Score
        </h1>
        
    </div>
    
    <!-- BARRA DE BÚSQUEDA CENTRADA -->
    <div class="w-full max-w-5xl relative z-20">
        @livewire('search-box')
    </div>

    <!-- Elementos de fondo decorativos (Mantenidos sutiles) -->
    <div class="fixed top-1/3 left-0 -z-10 w-96 h-96 bg-green-200/30 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
    <div class="fixed bottom-1/3 right-0 -z-10 w-96 h-96 bg-teal-200/30 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>

</div>

<style>
    /* Animación de fondo fluido */
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob {
        animation: blob 7s infinite;
    }
    .animation-delay-2000 {
        animation-delay: 2s;
    }
</style>
@endsection