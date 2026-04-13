<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    public function run()
    {
        Categoria::create(['nombre' => 'Videojuegos']);
        Categoria::create(['nombre' => 'Ropa']);
        Categoria::create(['nombre' => 'Electrónica']);
        Categoria::create(['nombre' => 'Juguetes']);
        Categoria::create(['nombre' => 'Alimentos']);
        Categoria::create(['nombre' => 'Accesorios']);
    }
}