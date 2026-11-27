<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with('categoria')->orderBy('id', 'desc')->paginate(5);
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::select('id', 'nombre')->orderBy('nombre')->get();
        return view('posts.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate(self::rules());
        $datos['imagen'] = $request->imagen?->store('imagenes') ?? '/imagenes/default.jpg';
        Post::create($datos);
        return redirect()->route('posts.index')->with('mensaje', 'Post Guardado');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $categorias = Categoria::select('id', 'nombre')->orderBy('nombre')->get();
        return view('posts.edit', compact('categorias', 'post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $imagenVieja = $post->imagen;
        $datos = $request->validate(self::rules($post->id));
        //dd($datos);
        if ($request->imagen) {
            $datos['imagen'] = $request->imagen->store('imagenes');
            if (basename($imagenVieja) !== 'default.jpg') Storage::delete($imagenVieja);
        }
        $post->update($datos);
        return redirect()->route('posts.index')->with('mensaje', 'Post Editado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $imagenVieja = $post->imagen;
        $post->delete();
        if (basename($imagenVieja) != 'default.jpg') {
            Storage::delete($imagenVieja);
        }
        return redirect()->route('posts.index')->with('mensaje', 'Post Eliminado');
    }
    private static function rules(?int $id = null)
    {
        return [
            'titulo' => ['required', 'string', 'min:3', 'max:50', 'unique:posts,titulo,' . $id],
            'contenido' => ['required', 'string', 'min:15', 'max:250'],
            'estado' => ['required', 'in:Publicado,Borrador'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'imagen' => ['nullable', 'image', 'max:2024']
        ];
    }

    public function updateEstado(Post $post)
    {
        $estado = $post->estado == 'Publicado' ? 'Borrador' : 'Publicado';
        $post->update(compact('estado'));
        return redirect()->route('posts.index');
    }
}
