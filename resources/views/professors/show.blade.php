@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] bg-[#fafafa] py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl">

        <!-- Mensajes de Estado -->
        @if (session('success'))
            <div class="bg-[#e5f5ef] border border-[#00a264] text-[#008552] px-6 py-4 rounded-xl relative mb-6 font-medium shadow-sm" role="alert">
                <span class="block sm:inline flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ session('success') }}
                </span>
            </div>
        @endif
        
        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl relative mb-6 font-medium shadow-sm" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Card Principal del Perfil -->
        <div class="bg-white shadow-sm border border-gray-200 rounded-3xl overflow-hidden mb-8">
            
            <!-- Encabezado del Perfil -->
            <div class="p-8 md:p-10 border-b border-gray-100 flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-8">
                <!-- Avatar / Inicial -->
                <div class="flex-shrink-0">
                    <div class="w-32 h-32 rounded-full bg-[#e5f5ef] flex items-center justify-center text-6xl text-[#00a264] font-extrabold border-4 border-white shadow-lg ring-1 ring-gray-100">
                        {{ substr($professor->name, 0, 1) }}
                    </div>
                </div>
                
                <div class="text-center md:text-left flex-grow w-full">
                    <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight mb-2">{{ $professor->name }}</h1>
                    <p class="text-xl font-medium text-[#00a264] mb-2">{{ $professor->department }}</p>
                    <div class="flex items-center justify-center md:justify-start text-gray-500 text-sm font-medium bg-gray-50 inline-flex px-3 py-1 rounded-full border border-gray-100">
                        <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        {{ $professor->campus->university->name }} • {{ $professor->campus->name }}
                    </div>
                </div>

                <!-- Scorecard Flotante (Desktop) -->
                <div class="bg-[#fafafa] rounded-2xl p-6 text-center border border-gray-100 min-w-[200px]">
                    <div class="text-xs text-gray-500 font-bold uppercase tracking-widest mb-2">Calificación Global</div>
                    <div class="flex items-baseline justify-center">
                        <span class="text-6xl font-extrabold text-gray-900 tracking-tighter">{{ number_format($averageRating, 1) }}</span>
                    </div>
                    <div class="flex justify-center mt-2 space-x-1">
                         @for ($i = 1; $i <= 5; $i++)
                            <svg class="w-6 h-6 {{ $i <= round($averageRating) ? 'text-[#00a264]' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.071 3.292a1 1 0 00.95.694h3.462c.969 0 1.371 1.24.588 1.83l-2.8 2.032a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.683-1.54 1.118l-2.8-2.032a1 1 0 00-1.175 0l-2.8 2.032c-.784.565-1.83-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118l-2.8-2.032c-.783-.589-.381-1.83.588-1.83h3.462a1 1 0 00.95-.694l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>
                    <div class="text-sm text-gray-400 mt-2 font-medium">{{ $professor->reviews->count() }} Reseñas</div>
                </div>
            </div>

            <!-- Contenido Principal: Grid 2 Columnas -->
            <div class="p-8 md:p-10 grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                <!-- Columna Izquierda: Información y Reseñas -->
                <div class="lg:col-span-2 space-y-12">
                    
                    <!-- Sección Sobre el Profesor -->
                    <section>
                        <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Acerca del Profesor</h3>
                        <div class="prose prose-green text-gray-600 leading-relaxed">
                            <p>{{ $professor->description ?? 'No se ha proporcionado una descripción detallada para este profesor.' }}</p>
                        </div>
                    </section>

                    <!-- Sección Materias -->
                    <section>
                        <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Materias Impartidas</h3>
                        <div class="flex flex-wrap gap-2">
                            @forelse ($professor->courses as $course)
                                <span class="bg-white text-gray-700 text-sm font-semibold px-4 py-2 rounded-full border border-gray-200 shadow-sm">
                                    {{ $course->name }}
                                </span>
                            @empty
                                <span class="text-gray-400 italic">No hay materias registradas.</span>
                            @endforelse
                        </div>
                    </section>

                    <!-- Sección Comentarios con Filtros -->
                    <section>
                        <div class="flex items-center justify-between mb-6" x-data="{ open: false }">
                            <h3 class="text-2xl font-bold text-gray-900">Reseñas de Estudiantes</h3>
                            
                            <!-- Dropdown de Filtros (AlpineJS) -->
                            <div class="relative">
                                <button @click="open = !open" @click.outside="open = false" class="flex items-center text-sm font-semibold text-gray-600 hover:text-[#00a264] transition-colors focus:outline-none bg-white border border-gray-200 px-4 py-2 rounded-full shadow-sm hover:shadow-md">
                                    <span class="mr-2">
                                        @switch(request('sort'))
                                            @case('oldest') Más antiguas @break
                                            @case('highest') Mayor calificación @break
                                            @case('lowest') Menor calificación @break
                                            @default Más recientes
                                        @endswitch
                                    </span>
                                    <svg class="w-4 h-4 transform transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>

                                <!-- Menú Desplegable -->
                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     style="display: none;" 
                                     class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-20 overflow-hidden">
                                    
                                    <div class="px-4 py-2 text-xs font-bold text-gray-400 uppercase tracking-wider">Ordenar por</div>
                                    
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'recent']) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-[#e5f5ef] hover:text-[#00a264] {{ request('sort', 'recent') == 'recent' ? 'bg-[#f0fdf4] text-[#00a264] font-bold' : '' }}">
                                        Más recientes
                                    </a>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'oldest']) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-[#e5f5ef] hover:text-[#00a264] {{ request('sort') == 'oldest' ? 'bg-[#f0fdf4] text-[#00a264] font-bold' : '' }}">
                                        Más antiguas
                                    </a>
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'highest']) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-[#e5f5ef] hover:text-[#00a264] {{ request('sort') == 'highest' ? 'bg-[#f0fdf4] text-[#00a264] font-bold' : '' }}">
                                        Mayor calificación
                                    </a>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'lowest']) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-[#e5f5ef] hover:text-[#00a264] {{ request('sort') == 'lowest' ? 'bg-[#f0fdf4] text-[#00a264] font-bold' : '' }}">
                                        Menor calificación
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="space-y-8">
                            <!-- BUCLE ACTUALIZADO: Usamos $reviews en lugar de ordenar aquí -->
                            @forelse ($reviews as $review)
                                <div class="bg-white border-b border-gray-100 pb-8 last:border-0">
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="bg-[#00a264] text-white text-sm font-bold px-2.5 py-1 rounded">
                                                {{ $review->rating }}.0
                                            </div>
                                            <span class="font-bold text-gray-900">{{ $review->user->name }}</span>
                                        </div>
                                        <span class="text-xs text-gray-400 font-medium uppercase tracking-wide">{{ $review->created_at->format('d M, Y') }}</span>
                                    </div>
                                    
                                    <div class="flex text-[#00a264] mb-3">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $review->rating ? 'fill-current' : 'text-gray-200 fill-current' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.071 3.292a1 1 0 00.95.694h3.462c.969 0 1.371 1.24.588 1.83l-2.8 2.032a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.683-1.54 1.118l-2.8-2.032a1 1 0 00-1.175 0l-2.8 2.032c-.784.565-1.83-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118l-2.8-2.032c-.783-.589-.381-1.83.588-1.83h3.462a1 1 0 00.95-.694l1.07-3.292z" /></svg>
                                        @endfor
                                    </div>

                                    @if($review->comment)
                                        <p class="text-gray-600 leading-relaxed text-base">"{{ $review->comment }}"</p>
                                    @else
                                        <p class="text-gray-400 italic text-sm">El estudiante no dejó un comentario escrito.</p>
                                    @endif
                                </div>
                            @empty
                                <div class="text-center py-12 bg-gray-50 rounded-2xl border border-gray-100 border-dashed">
                                    <p class="text-gray-500 font-medium">Aún no hay reseñas.</p>
                                    <p class="text-gray-400 text-sm">Sé el primero en compartir tu experiencia.</p>
                                </div>
                            @endforelse
                        </div>
                    </section>
                </div>

                <!-- Columna Derecha: Formulario Sticky -->
                <div class="lg:col-span-1">
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm sticky top-24">
                        <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-[#00a264]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            Calificar Experiencia
                        </h3>
                        
                        @guest
                            <div class="text-center py-8">
                                <div class="bg-[#e5f5ef] w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-[#00a264]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                </div>
                                <p class="text-gray-900 font-bold mb-2">¡Tu opinión cuenta!</p>
                                <p class="text-gray-500 text-sm mb-6">Inicia sesión para calificar a este profesor y ayudar a otros estudiantes.</p>
                                <a href="{{ route('login') }}" class="block w-full bg-[#00a264] hover:bg-[#008552] text-white font-bold py-3 px-4 rounded-full transition duration-150 text-center shadow-lg shadow-green-100 transform hover:-translate-y-0.5">
                                    Iniciar Sesión
                                </a>
                                <div class="mt-4 text-center">
                                    <a href="{{ route('register') }}" class="text-sm text-[#00a264] font-medium hover:underline">¿No tienes cuenta? Regístrate</a>
                                </div>
                            </div>
                        @else
                            @if (!$hasReviewed)
                                <form action="{{ route('professors.review.store', $professor) }}" method="POST" class="space-y-5">
                                    @csrf
                                    
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">Puntuación General</label>
                                        <div class="relative">
                                            <select name="rating" required class="block w-full pl-4 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-[#00a264] focus:border-[#00a264] sm:text-sm rounded-xl bg-gray-50 focus:bg-white transition-colors">
                                                <option value="" disabled selected>Selecciona una calificación...</option>
                                                <option value="5">⭐⭐⭐⭐⭐ Excelente</option>
                                                <option value="4">⭐⭐⭐⭐ Muy Bueno</option>
                                                <option value="3">⭐⭐⭐ Bueno</option>
                                                <option value="2">⭐⭐ Regular</option>
                                                <option value="1">⭐ Malo</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">Tu Reseña</label>
                                        <textarea name="comment" rows="5" class="shadow-sm focus:ring-[#00a264] focus:border-[#00a264] block w-full sm:text-sm border-gray-300 rounded-xl p-4 bg-gray-50 focus:bg-white transition-colors resize-none" placeholder="Comparte detalles sobre la clase, la claridad de las explicaciones y la dificultad..."></textarea>
                                    </div>

                                    <button type="submit" class="w-full flex justify-center py-4 px-6 border border-transparent rounded-full shadow-md text-base font-bold text-white bg-[#00a264] hover:bg-[#008552] focus:outline-none focus:ring-4 focus:ring-[#00a264]/30 transition duration-200 transform hover:-translate-y-0.5">
                                        Publicar Reseña
                                    </button>
                                </form>
                            @else
                                <div class="text-center py-8 bg-[#f0fdf4] rounded-2xl border border-green-100">
                                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm border border-green-50">
                                        <svg class="w-6 h-6 text-[#00a264]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <h4 class="text-gray-900 font-bold text-lg">¡Reseña Enviada!</h4>
                                    <p class="text-gray-600 text-sm mt-2 px-4">Gracias por contribuir a la comunidad de TeacherScore.</p>
                                </div>
                            @endif
                        @endguest
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection