<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = ['Medio ambiente', 'Educación', 'Sanidad', 'Animales', 'Transporte', 'Cultura'];

        foreach ($categorias as $nombre) {
            DB::table('categoria')->updateOrInsert(
                ['nombre' => $nombre],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
