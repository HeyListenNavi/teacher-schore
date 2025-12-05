@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex flex-col justify-center py-16 sm:px-6 lg:px-8 bg-white">
    
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-5xl font-extrabold text-gray-900 tracking-tight">
            Crear cuenta
        </h2>
        <p class="mt-4 text-center text-xl text-gray-500">
            ¿Ya tienes una cuenta?
            <a href="{{ route('login') }}" class="font-bold text-[#00a264] hover:underline transition-all">
                Inicia sesión aquí
            </a>
        </p>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-[600px]">
        <!-- Diseño Flat: Sin sombras, bordes sólidos suaves, padding amplio -->
        <div class="bg-white py-8 px-6 sm:rounded-3xl sm:px-12 border-2 border-gray-100">
            <form class="space-y-6" method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Nombre -->
                <div>
                    <label for="name" class="block text-lg font-bold text-gray-900 mb-2">
                        Nombre completo
                    </label>
                    <div class="mt-1">
                        <input id="name" name="name" type="text" required autofocus 
                            class="appearance-none block w-full px-5 py-2 border-2 border-gray-200 rounded-2xl text-lg placeholder-gray-400 focus:outline-none focus:ring-0 focus:border-[#00a264] transition duration-200 bg-gray-50 focus:bg-white">
                    </div>
                    @error('name') <p class="text-red-500 text-sm mt-2 font-semibold">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-lg font-bold text-gray-900 mb-2">
                        Correo electrónico
                    </label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" required 
                            class="appearance-none block w-full px-5 py-2 border-2 border-gray-200 rounded-2xl text-lg placeholder-gray-400 focus:outline-none focus:ring-0 focus:border-[#00a264] transition duration-200 bg-gray-50 focus:bg-white">
                    </div>
                    @error('email') <p class="text-red-500 text-sm mt-2 font-semibold">{{ $message }}</p> @enderror
                </div>

                <!-- Contraseña -->
                <div>
                    <label for="password" class="block text-lg font-bold text-gray-900 mb-2">
                        Contraseña
                    </label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" required 
                            class="appearance-none block w-full px-5 py-2 border-2 border-gray-200 rounded-2xl text-lg placeholder-gray-400 focus:outline-none focus:ring-0 focus:border-[#00a264] transition duration-200 bg-gray-50 focus:bg-white">
                    </div>
                    @error('password') <p class="text-red-500 text-sm mt-2 font-semibold">{{ $message }}</p> @enderror
                </div>

                <!-- Confirmar Contraseña -->
                <div>
                    <label for="password_confirmation" class="block text-lg font-bold text-gray-900 mb-2">
                        Confirmar contraseña
                    </label>
                    <div class="mt-1">
                        <input id="password_confirmation" name="password_confirmation" type="password" required 
                            class="appearance-none block w-full px-5 py-2 border-2 border-gray-200 rounded-2xl text-lg placeholder-gray-400 focus:outline-none focus:ring-0 focus:border-[#00a264] transition duration-200 bg-gray-50 focus:bg-white">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" 
                        class="w-full flex justify-center py-4 px-6 border border-transparent rounded-full text-xl font-extrabold text-white bg-[#00a264] hover:bg-[#008a55] focus:outline-none focus:ring-4 focus:ring-[#00a264]/20 transition duration-200 transform hover:-translate-y-1">
                        Registrarse
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection