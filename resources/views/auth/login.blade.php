@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex flex-col justify-center py-16 sm:px-6 lg:px-8 bg-white">
    
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-5xl font-extrabold text-gray-900 tracking-tight">
            Bienvenido
        </h2>
        <p class="mt-4 text-center text-xl text-gray-500">
            ¿No tienes cuenta?
            <a href="{{ route('register') }}" class="font-bold text-[#00a264] hover:underline transition-all">
                Regístrate aquí
            </a>
        </p>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-[500px]">
        <!-- Diseño Flat: Sin sombras, bordes sólidos suaves, padding amplio -->
        <div class="bg-white py-8 px-6 sm:rounded-3xl sm:px-12 border-2 border-gray-100">
            <form class="space-y-8" method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <label for="email" class="block text-lg font-bold text-gray-900 mb-2">
                        Correo electrónico
                    </label>
                    <div class="mt-1">
                        <!-- Inputs más grandes y planos -->
                        <input id="email" name="email" type="email" autocomplete="email" required 
                            class="appearance-none block w-full px-5 py-2 border-2 border-gray-200 rounded-2xl text-lg placeholder-gray-400 focus:outline-none focus:ring-0 focus:border-[#00a264] transition duration-200 bg-gray-50 focus:bg-white">
                    </div>
                    @error('email') <p class="text-red-500 text-sm mt-2 font-semibold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-lg font-bold text-gray-900 mb-2">
                        Contraseña
                    </label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="current-password" required 
                            class="appearance-none block w-full px-5 py-2 border-2 border-gray-200 rounded-2xl text-lg placeholder-gray-400 focus:outline-none focus:ring-0 focus:border-[#00a264] transition duration-200 bg-gray-50 focus:bg-white">
                    </div>
                    @error('password') <p class="text-red-500 text-sm mt-2 font-semibold">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center">
                    <input id="remember_me" name="remember" type="checkbox" 
                        class="h-6 w-6 text-[#00a264] focus:ring-0 border-2 border-gray-300 rounded cursor-pointer">
                    <label for="remember_me" class="ml-3 block text-base text-gray-600 cursor-pointer font-medium">
                        Mantener sesión iniciada
                    </label>
                </div>

                <div class="pt-2">
                    <button type="submit" 
                        class="w-full flex justify-center py-4 px-6 border border-transparent rounded-full text-xl font-extrabold text-white bg-[#00a264] hover:bg-[#008a55] focus:outline-none focus:ring-4 focus:ring-[#00a264]/20 transition duration-200 transform hover:-translate-y-1">
                        Iniciar sesión
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection