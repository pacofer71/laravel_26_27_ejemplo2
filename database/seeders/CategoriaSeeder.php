<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            'Tecnología'   => '#6366F1', // Índigo
            'Programación' => '#0D9488', // Verde azulado
            'Diseño'      => '#EC4899', // Rosa
            'Tutoriales'   => '#F59E0B', // Ámbar
            'Noticias'     => '#64748B', // Gris azulado
        ];
        foreach($categorias as $nombre=>$color){
            Categoria::create(compact('nombre', 'color'));
        }
    }
}
