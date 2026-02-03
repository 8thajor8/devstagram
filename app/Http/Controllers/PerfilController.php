<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;

class PerfilController extends Controller
{
    public function __construct(){

        $this->middleware('auth');

    }
    //
    public function index(){
       
        return view('perfil.index',[]);

    }
    //
    public function store(Request $request){
       
        $request->request->add(['username' => Str::slug($request->username)]);
        
        $request->validate([
                
            'username'=> 'required|unique:users,username,'.auth()->user()->id, '|min:3|max:20',

        ]);

        if($request->imagen){
            $imagen = $request ->file('imagen');

            $nombreImagen = Str::uuid() . '.' . $imagen->extension();

            $imagenServidor = Image::read($imagen);

            $imagenServidor->cover(1000,1000);

            $imagenPath = public_path('perfiles') . '/' . $nombreImagen;
            $imagenServidor->save($imagenPath);

        }

        $usuario = User::find(auth()->user()->id);

        $usuario->username = $request->username;
        $usuario->imagen = $nombreImagen ?? auth()->user()->imagen ?? NULL;
        $usuario->save();

        return redirect()->route('posts.index', $usuario->username);
        

    }
}
