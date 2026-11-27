@extends('layouts.base')
@section('titulo')
    Editar Post
@endsection
@section('cabecera')
    Editar Post
@endsection
@section('contenido')
    <form action="{{ route('posts.update', $post) }}" method="POST"
        class="w-3/4 mx-auto bg-white rounded-2xl shadow-sm border border-gray-200 p-6 space-y-6"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <!-- Título -->
        <div>
            <label for="titulo" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fa-solid fa-heading text-indigo-500 mr-1.5"></i>
                Título del post
            </label>

            <input type="text" name="titulo" id="titulo" placeholder="Escribe el título del post..."
                class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200"
                value={{ @old('titulo', $post->titulo) }}>
            <x-errores nomError="titulo" />
        </div>

        <!-- Contenido -->
        <div>
            <label for="contenido" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fa-solid fa-align-left text-indigo-500 mr-1.5"></i>
                Contenido
            </label>

            <textarea name="contenido" id="contenido" rows="6" placeholder="Escribe el contenido del post..."
                class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200 resize-y">{{ @old('contenido', $post->contenido) }}</textarea>
            <x-errores nomError="contenido" />
        </div>

        <!-- Categoría -->
        <div>
            <label for="categoria_id" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fa-solid fa-tag text-indigo-500 mr-1.5"></i>
                Categoría
            </label>

            <select name="categoria_id" id="categoria_id"
                class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                <option value="">Selecciona una categoría</option>
                @foreach ($categorias as $item)
                    <option value="{{ $item->id }}" @selected(@old('categoria_id', $post->categoria->id) == $item->id)>{{ $item->nombre }}</option>
                @endforeach
            </select>
            <x-errores nomError="categoria_id" />
        </div>

        <!-- Estado -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-3">
                <i class="fa-solid fa-toggle-on text-indigo-500 mr-1.5"></i>
                Estado del post
            </label>

            <div class="flex flex-wrap items-center gap-6">

                <!-- Publicado -->
                <label class="inline-flex items-center gap-2.5 cursor-pointer group">
                    <input type="radio" name="estado" value="Publicado" @checked(@old('estado', $post->estado) == 'Publicado')
                        class="w-4 h-4 accent-green-600 cursor-pointer">
                    <span
                        class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 group-hover:text-green-700 transition">
                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                        Publicado
                    </span>
                </label>

                <!-- Borrador -->
                <label class="inline-flex items-center gap-2.5 cursor-pointer group">
                    <input type="radio" name="estado" value="Borrador" class="w-4 h-4 accent-amber-500 cursor-pointer"
                        @checked(@old('estado', $post->estado) == 'Borrador')>
                    <span
                        class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 group-hover:text-amber-700 transition">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        Borrador
                    </span>
                </label>

            </div>
            <x-errores nomError="estado" />
        </div>
        <label class="block text-sm font-semibold text-gray-700 mb-3">
            <i class="fa-solid fa-image text-indigo-500 mr-1.5"></i>
            Imagen
        </label>
        <div class="w-full h-96 rounded-lg bg-slate-100 relative">
            <input type="file" class="hidden" id="cimagen" name="imagen" accept="image/*"
            onchange="preview.src=window.URL.createObjectURL(this.files[0]);" />
            <label for="cimagen"
                class="p-2 absolute bottom-2 right-2 rounded-lg bg-slate-700 hover:bg-slate-900 text-white font-semibold">
                SUBIR
            </label>
            <img src="{{Storage::url($post->imagen)}}" id="preview" class="bject-cover w-full h-full" />
        </div>
        <x-errores nomError="imagen" />


        <!-- Botones -->
        <div class="flex items-center justify-end gap-3 pt-5 border-t border-gray-100">

            <a href="{{ route('posts.index') }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-gray-300 text-gray-600 font-semibold text-sm hover:bg-gray-50 transition duration-200">
                <i class="fa-solid fa-xmark"></i>
                Cancelar
            </a>

            <button type="submit"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 text-white font-semibold text-sm hover:bg-indigo-700 shadow-sm transition duration-200">
                <i class="fa-solid fa-floppy-disk"></i>
                Enviar
            </button>

        </div>

    </form>
@endsection
