@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] bg-[#fafafa] py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Encabezado simple -->
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                Resultados de la Búsqueda
            </h1>
            <p class="mt-2 text-gray-500">
                Encuentra y califica a los mejores profesores.
            </p>
        </div>
        
        <!-- Grid de Resultados -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($professors as $professor)
                <a href="{{ route('professors.show', $professor->id) }}" class="block group h-full">
                    <!-- Tarjeta estilo Glassdoor: Borde suave, esquinas redondeadas, sin sombra pesada -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 h-full flex flex-col justify-between hover:border-[#00a264] hover:shadow-md transition-all duration-200">
                        
                        <div>
                            <div class="flex justify-between items-start">
                                <div>
                                    <!-- Nombre con hover verde -->
                                    <h2 class="text-xl font-bold text-gray-900 group-hover:text-[#00a264] transition-colors line-clamp-1">
                                        {{ $professor->name }}
                                    </h2>
                                    <!-- Departamento (si existe) o Universidad -->
                                    <p class="text-sm font-medium text-gray-500 mt-1">
                                        {{ $professor->department ?? 'Profesor' }}
                                    </p>
                                </div>
                                
                                <!-- Badge de Calificación -->
                                <div class="flex-shrink-0 bg-[#e5f5ef] text-[#00a264] font-extrabold px-3 py-1 rounded-lg text-lg">
                                    {{ number_format($professor->reviews_avg_rating, 1) ?? 'N/A' }}
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <p class="text-sm text-gray-700 font-semibold">
                                    {{ $professor->campus->university->name }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $professor->campus->name }}
                                </p>
                            </div>
                        </div>

                        <!-- Footer de la tarjeta con estrellas -->
                        <div class="mt-6 pt-4 border-t border-gray-50 flex items-center justify-between">
                            <div class="flex items-center space-x-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <!-- Estrellas Verdes al estilo Glassdoor -->
                                    <svg class="w-5 h-5 {{ $i <= round($professor->reviews_avg_rating) ? 'text-[#00a264]' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.071 3.292a1 1 0 00.95.694h3.462c.969 0 1.371 1.24.588 1.83l-2.8 2.032a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.683-1.54 1.118l-2.8-2.032a1 1 0 00-1.175 0l-2.8 2.032c-.784.565-1.83-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118l-2.8-2.032c-.783-.589-.381-1.83.588-1.83h3.462a1 1 0 00.95-.694l1.07-3.292z" />
                                    </svg>
                                @endfor
                            </div>
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wide">
                                {{ $professor->reviews->count() }} Reseñas
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full flex flex-col items-center justify-center py-12 text-center bg-white rounded-2xl border border-gray-200 border-dashed">
                    <svg class="h-12 w-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900">No se encontraron profesores</h3>
                    <p class="mt-1 text-sm text-gray-500">Intenta ajustar los filtros de búsqueda o verifica la ortografía.</p>
                </div>
            @endforelse
        </div>
        
        <div class="mt-12 flex justify-center custom-pagination">
            {{ $professors->links() }}
        </div>
    </div>
</div>

<style>
    /* Estilos de paginación redondos y CLAROS (Verde) */
    span.shadow-sm {
        box-shadow: none !important;
    } 
    /* Enlaces normales (no activos) */
    .custom-pagination nav a, 
    .custom-pagination nav button {
        border-radius: 9999px !important; 
        width: 40px; 
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0 4px;
        border: 1px solid #e5e7eb !important; /* Borde gris muy suave */
        color: #00a264 !important; /* TEXTO VERDE, NO NEGRO */
        background-color: #ffffff !important;
        font-weight: 600;
        padding: 0 !important;
        text-decoration: none;
        transition: all 0.2s ease-in-out;
    }

    /* Estado Activo (Página actual) */
    .custom-pagination nav span[aria-current="page"] > span {
        border-radius: 9999px !important;
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0 4px;
        background-color: #00a264 !important; /* Fondo Verde Sólido */
        border: 1px solid #00a264 !important;
        color: #ffffff !important; /* Texto Blanco */
        font-weight: bold;
    }

    /* Estado Deshabilitado (Ej. "Anterior" en la primera página) */
    .custom-pagination nav span[aria-disabled="true"] > span {
        border-radius: 9999px !important;
        width: 40px; /* O auto si son flechas */
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0 4px;
        color: #d1d5db !important; /* Gris muy claro */
        border: 1px solid #f3f4f6 !important;
        background-color: #ffffff !important;
    }
    
    /* Flechas de Anterior/Siguiente Deshabilitadas (ajuste especial) */
    .custom-pagination nav span[aria-disabled="true"][aria-label*="Next"] > span,
    .custom-pagination nav span[aria-disabled="true"][aria-label*="Previous"] > span {
        width: auto !important;
        padding: 0 15px !important;
    }

    /* Estado Hover para enlaces */
    .custom-pagination nav a:hover {
        background-color: #e5f5ef !important; /* Fondo verde muy claro al pasar mouse */
        border-color: #00a264 !important;
        color: #008552 !important; /* Verde un poco más oscuro */
        box-shadow: 0 2px 5px rgba(0, 162, 100, 0.1);
    }

    /* Ajuste para flechas activas "Previous/Next" */
    .custom-pagination nav a[rel="prev"], 
    .custom-pagination nav a[rel="next"] {
        width: auto !important;
        padding: 0 15px !important;
    }
    
    /* Limpieza general */
    .custom-pagination p.text-sm { display: none; }
    .custom-pagination nav > div:first-child { display: none; }
    .custom-pagination nav > div:last-child { box-shadow: none !important; border: none !important; background: transparent !important; }
    .custom-pagination nav div[class*="flex"] { gap: 4px; }
</style>
@endsection