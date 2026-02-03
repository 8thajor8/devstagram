@extends('layouts.app')

@section('titulo')
    Inicia Sesion en DevStagram
@endsection

@section('contenido')
    <div class="md:flex md:justify-center md:gap-10  md:items-center ">
        <div class="md:w-6/12 p-5">
            <img src="{{asset('img/login.jpg')}}" alt="Imagen LogIn de Usuarios">
        </div>

        <div class="md:w-4/12 bg-white p-6 shadow-xl rounded-lg">
            <form action="{{route('login')}}" method="POST" novalidate>
                @csrf
                

                <div class="mb-5">
                    <label for="email" class="mb-2 block uppercase text-gray-500 font-bold" >
                        Email
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        placeholder="Tu Email de registro"
                        @class([
                            'border border-gray-300 p-3 w-full rounded-lg bg-white',
                            'border-red-500' => $errors->has('email'),
                        ])
                        value="{{ old('email')}}"
                    >
                    @error('email')
                        <p class="bg-red-300 text-white  my-2 rounded-lg text-sm p-2 text-center uppercase font-bold">{{ $message }}</p>
                    @enderror                    
                </div>

                <div class="mb-5">
                    <label for="password" class="mb-2 block uppercase text-gray-500 font-bold" >
                        Password
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        placeholder="Tu Contraseña"
                        @class([
                            'border border-gray-300 p-3 w-full rounded-lg bg-white',
                            'border-red-500' => $errors->has('password'),
                        ])
                    >
                    @error('password')
                        <p class="bg-red-300 text-white  my-2 rounded-lg text-sm p-2 text-center uppercase font-bold">{{ $message }}</p>
                    @enderror                    
                </div>

                    @if(session('mensaje'))
                        <p class="bg-red-300 text-white  my-2 rounded-lg text-sm p-2 text-center uppercase font-bold">{{ session('mensaje') }}</p>
                    @endif

                <div class="mb-5">
                    <input type="checkbox" name="remember"> <label class="text-gray-500 text-sm"> Mantener Mi Sesion Abierta </label>
                </div>
                <input type="submit" value="LogIn" class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer uppercase font-bold w-full p-3 text-white rounded-lg">
            </form>
        </div>
    </div>

@endsection

