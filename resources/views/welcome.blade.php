@extends('layouts.base')
@section('titulo')
Inicio
@endsection
@section('cabecera')
Posts Al-Andalus
@endsection
@section('contenido')
<div class="w-full flex justify-evenly gap-2 p-2">
<a href="{{route('categorias.index')}}" class="block p-3 rounded-xl bg-green-600 text-white font-semibold hover:bg-green-800">
    <i class="fas fa-layer-group mr-2"></i>Categorias
</a>
<a href="{{route('posts.index')}}" class="block p-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-800">
    <i class="fas fa-newspaper mr-2"></i>Posts
</a>
</div>
@endsection