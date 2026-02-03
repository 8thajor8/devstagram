@extends('layouts.app')

@section('titulo')
    {{$post->titulo}}
@endsection

@section('contenido')
    <div class="container mx-auto md:flex">
        <div class="md:w-1/2">
            <img src="{{ asset('uploads' . '/' . $post->imagen)}}" alt=" Imagen de {{$post->titulo}}">

           
                @auth

                    <livewire:post-like :post="$post" />
                    
                @endauth

                


            <div >
                <p class="font-bold">{{$post->user->username}}</p>              
                <p class="text-sm text-gray-500">{{$post->created_at->diffForHumans()}}</p>
                <p class="mt-5">
                    {{$post->descripcion}}
                </p>
            </div>

            @auth
                @if ($post->user_id == auth()->user()->id )
                    <form action="{{ route('posts.destroy', $post)}}" method="POST">
                        @method('DELETE')
                        @csrf
                        <input
                            type="submit"
                            value="Eliminar Publicacion"
                            class="bg-red-500 hover:bg-red-600 p-2 rounded text-white cursor-pointer font-bold mt-4"
                        >
                    </form>      
                @endif          
            @endauth
        </div>


        
        <div class="md:w-1/2 p-5">
            
            <div class="shadow bg-white p-5 mb-5">
                
                @auth
                    
                <p class="text-xl font-bold text-center mb-4">Agrega un nuevo comentario</p>

                @if(session('mensaje'))
                    <div class="bg-green-500 p-2 rounded-lg mb-6 text-white text-center uppercase font-bold">
                        {{session('mensaje')}}
                    </div> 
                @endif

                <form action="{{route('comentarios.store', ['post' => $post, 'user' => $post->user])}}" method="POST" novalidate>
                    @csrf      

                    <div class="mb-5">
                        <label for="descripcion" class="mb-2 block uppercase text-gray-500 font-bold" >
                            Añade un comentario
                        </label>
                        <textarea
                            id="comentario"
                            name="comentario"
                            placeholder="Agrega un comentario"
                            @class([
                                'border border-gray-300 p-3 w-full rounded-lg bg-white',
                                'border-red-500' => $errors->has('comentario'),
                            ])

                        ></textarea>
                        @error('comentario')
                            <p class="bg-red-300 text-white  my-2 rounded-lg text-sm p-2 text-center uppercase font-bold">{{ $message }}</p>
                        @enderror                    
                    </div>

                    <input type="submit" value="Comentar" class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer uppercase font-bold w-full p-3 text-white rounded-lg">

                </form>
                @endauth

                <div class="bg-white shadow mb-5 max-h-96 overflow-y-scroll">
                    @if ($post->comentarios->count())
                        @foreach ( $post->comentarios as $comentario )
                            <div class="p-5 border-gray-300 border-b">
                                <a href="{{route('posts.index', ['user'=> $comentario->user->username])}}" class="font-bold">{{$comentario->user->username}}</a>
                                <p class="">{{$comentario->comentario}}</p>
                                <p class="text-sm text-gray-500"> {{$comentario->created_at->diffForHumans()}}
                            </div>
                        @endforeach
                    @else
                        <p class="p-10 text-center">No hay Comentarios Aun</p>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection