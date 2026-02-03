@extends('layouts.app')

@section('titulo')
    Editar Perfil: {{auth()->user()->username}}
@endsection

@section('contenido')
    
    <div class="md:flex md:justify-center">
        <div class="md:w-1/2 bg-white shadow p-6">
            <form class="mt-10 md:mt-0" action="{{route('perfil.store')}}" method="POST" enctype="multipart/form-data">
                 @csrf
                
                <div class="mb-5">
                    <label for="username" class="mb-2 block uppercase text-gray-500 font-bold" >
                        Username
                    </label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        placeholder="Tu Nombre de Usuario"
                        @class([
                            'border border-gray-300 p-3 w-full rounded-lg bg-white',
                            'border-red-500' => $errors->has('username'),
                        ])
                        value="{{ auth()->user()->username }}"
                    >
                    @error('username')
                        <p class="bg-red-300 text-white  my-2 rounded-lg text-sm p-2 text-center uppercase font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="imagen" class="mb-2 block uppercase text-gray-500 font-bold" >
                        Imagen de Perfil
                    </label>
                    <input
                        id="imagen"
                        name="imagen"
                        type="file"
                        placeholder="Tu foto de perfil"
                        class="file:mr-4 file:py-2 file:px-4
                            file:rounded-lg file:border-0
                            file:text-sm file:font-semibold
                            file:bg-indigo-50 file:text-gray-700
                            hover:file:bg-indigo-100 hover:file:cursor-pointer"
                        accept=".jpg, .jpeg, .png "
                    >
                
                </div>

                <input type="submit" value="Guardar Cambios" class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer uppercase font-bold w-full p-3 text-white rounded-lg">
            
            </form>
        </div>  
    </div>

@endsection