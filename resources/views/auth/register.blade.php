@extends('layouts.app')

@section('titulo')
    Registrate en Devstagram
@endsection

@section('contenido')
    <div class="md:flex md:justify-center md:gap-10  md:items-center ">
        <div class="md:w-6/12 p-5">
            <img src="{{asset('img/registrar.jpg')}}" alt="Imagen Registro de Usuarios">
        </div>

        <div class="md:w-4/12 bg-white p-6 shadow-xl rounded-lg">
            <form action="{{route('register')}}" method="POST" novalidate>
                @csrf
                <div class="mb-5">
                    <label for="name" class="mb-2 block uppercase text-gray-500 font-bold" >
                        Nombre
                    </label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        placeholder="Tu Nombre"
                        @class([
                            'border border-gray-300 p-3 w-full rounded-lg bg-white',
                            'border-red-500' => $errors->has('name'),
                        ])
                        value="{{ old('name')}}"
                    >
                    @error('name')
                        <p class="bg-red-300 text-white  my-2 rounded-lg text-sm p-2 text-center uppercase font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="username" class="mb-2 block uppercase text-gray-500 font-bold" >
                        Username
                    </label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        placeholder="Tu Nombre de usuario"
                        @class([
                            'border border-gray-300 p-3 w-full rounded-lg bg-white',
                            'border-red-500' => $errors->has('username'),
                        ])
                        value="{{ old('username')}}"
                    >
                    @error('username')
                        <p class="bg-red-300 text-white  my-2 rounded-lg text-sm p-2 text-center uppercase font-bold">{{ $message }}</p>
                    @enderror                    
                </div>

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

                <div class="mb-5">
                    <label for="password_confirmation" class="mb-2 block uppercase text-gray-500 font-bold" >
                        Repetir Password
                    </label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        placeholder="Repite tu Contraseña"
                        @class([
                            'border border-gray-300 p-3 w-full rounded-lg bg-white',
                            'border-red-500' => $errors->has('password_confirmation'),
                        ])
                    >
                    @error('password_confirmation')
                        <p class="bg-red-300 text-white  my-2 rounded-lg text-sm p-2 text-center uppercase font-bold">{{ $message }}</p>
                    @enderror                    
                </div>

                <input type="submit" value="Crear Cuenta" class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer uppercase font-bold w-full p-3 text-white rounded-lg">
            </form>
        </div>
    </div>

@endsection

