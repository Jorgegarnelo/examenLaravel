<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Prenda;

class PrendaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Prenda::create(['nombre' => 'Camiseta', 'descripcion' => 'Algodón', 'precio' => 15.99]);
        Prenda::create(['nombre' => 'Pantalon', 'descripcion' => 'Vaquero', 'precio' => 29.50]);
        Prenda::create(['nombre' => 'Sudadera', 'descripcion' => 'normal', 'precio' => 80.00]);
    }
}
