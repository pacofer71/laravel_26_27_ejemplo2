@extends('layouts.base')
@section('titulo')
    Categorias
@endsection
@section('cabecera')
    Gestionar categorias
@endsection
@section('contenido')
    <div class="flex justify-end items-center p-5 border-b border-gray-100">
        <a href="{{ route('categorias.create') }}"
            class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition duration-200 shadow-sm">
            <i class="fa-solid fa-plus"></i>
            Crear categoría
        </a>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Id</th>
                        <th class="px-6 py-4 font-semibold">Nombre</th>
                        <th class="px-6 py-4 font-semibold">Color</th>
                        <th class="px-6 py-4 font-semibold text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    <!-- Fila de ejemplo -->
                    @foreach ($categorias as $item)
                        <tr class="hover:bg-gray-50/80 transition duration-150">

                            <td class="px-6 py-4 text-gray-500 font-medium">
                                #{{ $item->id }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="font-semibold text-gray-800">
                                    {{ $item->nombre }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div
                                    class="inline-flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-xl px-3 py-2">
                                    <div class="w-7 h-7 rounded-lg bg-[{{ $item->color }}] shadow-sm ring-1 ring-black/5">
                                    </div>
                                    <span class="font-mono text-xs font-semibold text-gray-600">
                                        {{ $item->color }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <form action="{{ route('categorias.destroy', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div class="flex items-center justify-center gap-2">

                                        <!-- Editar -->
                                        <a href="{{route('categorias.edit', $item)}}" title="Editar"
                                            class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-indigo-600 bg-indigo-50 hover:bg-indigo-100 transition duration-200">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <!-- Eliminar -->
                                        <button type="submit" onclick="return confirm('¿Eliminar definitivamente?')"
                                            class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-red-600 bg-red-50 hover:bg-red-100 transition duration-200">
                                            <i class="fa-solid fa-trash-can"></i>
                                    </button>

                                    </div>
                                </form>
                            </td>

                        </tr>
                    @endforeach
                    <!-- Fin fila de ejemplo -->

                </tbody>
            </table>
        </div>

    </div>
@endsection
@section('misalertas')
<x-mensaje />
@endsection
