<form wire:submit.prevent="search" class="w-full relative">
    
    <!-- CONTENEDOR PRINCIPAL: rounded-full para forma de píldora completa -->
    <div class="flex bg-white border border-gray-300 rounded-full p-1 items-center space-x-0 relative z-10 shadow-sm">
        
        <!-- 1. SELECTOR DE UNIVERSIDAD (Con AlpineJS) -->
        <div class="relative flex-shrink-0" x-data="{ open: false }" @click.outside="open = false">
            
            <!-- Botón del Selector: rounded-l-full y pl-6 para compensar la curva -->
            <button 
                type="button" 
                @click="open = !open"
                class="flex justify-between items-center w-52 p-3 pl-6 h-full rounded-l-full hover:bg-gray-100 transition duration-150 text-gray-700 font-semibold border-r border-gray-200 focus:outline-none"
            >
                <!-- Texto cortado -->
                <span class="block truncate w-full text-left" title="{{ $selectedUniversityName }}">
                    {{ $selectedUniversityName }}
                </span>
                <!-- Flecha -->
                <svg class="w-4 h-4 ml-2 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            
            <!-- POPUP FLOTANTE -->
            <div x-show="open" 
                 x-transition.opacity.duration.200ms
                 style="display: none;"
                 class="absolute top-full left-0 z-50 w-80 mt-2 bg-white border border-gray-200 rounded-xl shadow-xl max-h-72 overflow-y-auto">
                @foreach ($universities as $university)
                    <div @click="open = false; $wire.selectUniversity({{ $university->id }})" 
                         class="px-4 py-3 cursor-pointer text-gray-700 transition duration-150 border-b border-gray-50 last:border-0 hover:bg-[#e5f5ef] hover:text-[#00a264] @if($selectedUniversityId == $university->id) bg-[#e5f5ef] font-bold text-[#00a264] @endif">
                        {{ $university->name }}
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 2. SELECTOR DE CAMPUS (Con AlpineJS) -->
        <div class="relative flex-shrink-0" x-data="{ open: false }" @click.outside="open = false">
            <button 
                type="button" 
                @if (!$campuses->count()) disabled @endif
                @click="open = !open"
                class="flex justify-between items-center w-44 p-3 h-full hover:bg-gray-100 transition duration-150 text-gray-700 font-semibold border-r border-gray-200 focus:outline-none disabled:bg-white disabled:opacity-60"
            >
                <span class="block truncate w-full text-left" title="{{ $selectedCampusName }}">
                    {{ $selectedCampusName }}
                </span>
                <svg class="w-4 h-4 ml-2 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            
            <!-- POPUP FLOTANTE -->
            <div x-show="open" 
                 x-transition.opacity.duration.200ms
                 style="display: none;"
                 class="absolute top-full left-0 z-50 w-64 mt-2 bg-white border border-gray-200 rounded-xl shadow-xl max-h-72 overflow-y-auto">
                @foreach ($campuses as $campus)
                    <div @click="open = false; $wire.selectCampus({{ $campus->id }})" 
                         class="px-4 py-3 cursor-pointer text-gray-700 transition duration-150 border-b border-gray-50 last:border-0 hover:bg-[#e5f5ef] hover:text-[#00a264] @if($selectedCampusId == $campus->id) bg-[#e5f5ef] font-bold text-[#00a264] @endif">
                        {{ $campus->name }}
                    </div>
                @endforeach
            </div>
        </div>
        
        <!-- 3. INPUT DE BÚSQUEDA -->
        <input 
            type="text" 
            wire:model.live.debounce.300ms="searchQuery"
            placeholder="Busca por nombre o materia..." 
            class="flex-grow p-4 border-none text-gray-800 placeholder-gray-400 focus:ring-0 focus:outline-none bg-transparent"
        >

        <!-- 4. BOTÓN BUSCAR -->
        <div class="pr-1">
            <button type="submit" class="bg-[#00a264] hover:bg-[#008552] text-white px-8 py-3 rounded-full font-bold transition duration-200 flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                Buscar
            </button>
        </div>
    </div>

    <!-- SUGERENCIAS EN VIVO -->
    @if (!empty($searchQuery) && count($suggestions) > 0)
        <!-- Se cambió z-0 a z-50 para asegurar que flote sobre el resto del contenido -->
        <div class="absolute z-50 w-full mt-2 bg-white border border-gray-200 rounded-xl shadow-xl max-h-80 overflow-y-auto pt-2">
            @foreach ($suggestions as $professor)
                <a href="{{ route('professors.show', $professor->id) }}" 
                   class="block px-4 py-3 border-b border-gray-50 last:border-0 hover:bg-[#e5f5ef] transition duration-150 group">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-bold text-gray-800 group-hover:text-[#00a264]">{{ $professor->name }}</p>
                            <p class="text-sm text-gray-500">{{ $professor->campus->university->name }} • {{ $professor->campus->name }}</p>
                        </div>
                        <span class="text-sm text-[#00a264] font-medium opacity-0 group-hover:opacity-100 transition-opacity">Ver Perfil &rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</form>