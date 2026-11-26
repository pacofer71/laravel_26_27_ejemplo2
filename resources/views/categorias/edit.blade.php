@extends('layouts.base')
@section('titulo')
    Editar Categoria
@endsection
@section('cabecera')
    Editar Categoria
@endsection
@section('contenido')
    <form action="{{ route('categorias.update', $categoria) }}" method="POST"
        class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 space-y-6">
        @csrf
        @method('PUT')
        <!-- Nombre de la categoría -->
        <div>
            <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fa-solid fa-tag text-indigo-500 mr-1"></i>
                Nombre de la categoría
            </label>

            <input type="text" name="nombre" id="nombre" placeholder="Ej. Tecnología" value="{{ @old('nombre', $categoria->nombre) }}"
                class="w-full px-4 py-3 rounded-xl border border-gray-300 text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
            <x-errores nomError="nombre" />
        </div>

        <!-- Color de la categoría -->
        <div>
            <label for="color" class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fa-solid fa-palette text-indigo-500 mr-1"></i>
                Color de la categoría
            </label>

            <div class="flex items-center gap-3">
                <input type="color" name="color" id="color" value="{{ @old('color', $categoria->color) }}"
                    class="w-14 h-12 p-1 bg-white border border-gray-300 rounded-xl cursor-pointer">

                <div class="flex-1 px-4 py-3 rounded-xl bg-gray-50 border border-gray-200">
                    <span class="text-xs text-gray-500 block mb-1">Código hexadecimal</span>
                    <span class="font-mono font-semibold text-gray-700">#6366F1</span>
                </div>
                <x-errores nomError="color" />
            </div>

            <p class="text-xs text-gray-400 mt-2">
                Selecciona un color para identificar visualmente la categoría.
            </p>
        </div>

        <!-- Botones -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">

            <a href="{{route('categorias.index')}}"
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
