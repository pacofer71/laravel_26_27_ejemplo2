@extends('layouts.base')
@section('titulo')
    Posts
@endsection
@section('cabecera')
    Gestionar Posts
@endsection
@section('contenido')
    <!-- Botón crear post -->
    <div class="flex justify-end mb-6">
        <a href="{{ route('posts.create') }}"
            class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-3 rounded-xl shadow-sm transition duration-200">
            <i class="fa-solid fa-plus"></i>
            Crear post
        </a>
    </div>

    <!-- Grid de posts -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        <!-- Card de ejemplo -->
        @foreach ($posts as $item)
            <article @class([
                'bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition duration-300 flex flex-col',
                'md:col-span-2' => $loop->first,
                //resaltar card
                'hover:scale-[1.02] hover:shadow-xl hover:border-slate-400',
                'transition-all duration-300 ease-in-out',
                'transform-gpu cursor-pointer',
            ])>

                <!-- Imagen del post -->
                <div class="w-full h-52 overflow-hidden bg-gray-100">
                    <img src="{{ Storage::url($item->imagen) }}" alt="Imagen del post" class="w-full h-full object-cover">
                </div>

                <!-- Contenido -->
                <div class="p-5 flex flex-col flex-1">

                    <!-- Categoría y estado -->
                    <div class="flex items-center justify-between gap-2 mb-4">

                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[{{ $item->categoria->color }}] text-white">
                            <i class="fa-solid fa-tag mr-1.5"></i>
                            {{ $item->categoria->nombre }}
                        </span>
                        <form action="{{route('posts.update1', $item)}}" method='POST'>
                            @csrf 
                            @method('PATCH')
                            <button @class([
                                'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold',
                                'bg-green-100 text-green-700' => $item->estado == 'Publicado',
                                'bg-red-100 text-red-700' => $item->estado == 'Borrador',
                            ]) type='submit'>
                                <span @class([
                                    'w-1.5 h-1.5 rounded-full',
                                    'bg-green-500' => $item->estado == 'Publicado',
                                    'bg-red-500' => $item->estado == 'Borrador',
                                ])></span>
                                {{ $item->estado }}
                            </button>
                        </form>

                    </div>

                    <!-- Título -->
                    <h2 class="text-lg font-bold text-gray-800 mb-3">
                        {{ $item->titulo }}
                    </h2>

                    <!-- Contenido completo -->
                    <p class="text-sm text-gray-600 leading-relaxed">
                        {{ $item->contenido }}
                    </p>

                    <!-- Separador -->
                    <div class="border-t border-gray-100 mt-5 pt-4">

                        <!-- Acciones -->
                        <div class="flex items-center justify-end gap-2">
                            <form action="{{ route('posts.destroy', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <a href="{{ route('posts.edit', $item) }}"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 transition duration-200">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    Editar
                                </a>

                                <button type='submit' onclick="return confirm('¿Borrar Post?')"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 transition duration-200">
                                    <i class="fa-solid fa-trash-can"></i>
                                    Borrar
                                </button>
                            </form>

                        </div>

                    </div>

                </div>

            </article>
        @endforeach
        <!-- Fin card de ejemplo -->

    </div>
    <div class="mt-2">
        {{ $posts->links() }}
    </div>
@endsection
@section('misalertas')
    <x-mensaje />
@endsection
