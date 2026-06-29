<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Usuario de acceso
        Usuario::updateOrCreate(
            ['email' => 'admin@pos.com'],
            ['nombre' => 'Administrador', 'contrasena' => Hash::make('password')]
        );

        // Categorías
        $bebidas   = Categoria::firstOrCreate(['nombre' => 'Bebidas'], ['descripcion' => 'Refrescos, agua y jugos']);
        $snacks    = Categoria::firstOrCreate(['nombre' => 'Snacks'], ['descripcion' => 'Frituras y dulces']);
        $abarrotes = Categoria::firstOrCreate(['nombre' => 'Abarrotes'], ['descripcion' => 'Productos básicos']);
        $limpieza  = Categoria::firstOrCreate(['nombre' => 'Limpieza'], ['descripcion' => 'Artículos de aseo']);

        // Productos de ejemplo
        $productos = [
            ['codigo' => 'BEB-001', 'nombre' => 'Coca-Cola 600ml',    'precio' => 18.00, 'existencias' => 48, 'categoria_id' => $bebidas->id],
            ['codigo' => 'BEB-002', 'nombre' => 'Agua Ciel 1L',       'precio' => 12.00, 'existencias' => 60, 'categoria_id' => $bebidas->id],
            ['codigo' => 'BEB-003', 'nombre' => 'Jugo Del Valle',     'precio' => 15.50, 'existencias' => 3,  'categoria_id' => $bebidas->id],
            ['codigo' => 'SNK-001', 'nombre' => 'Sabritas Original',  'precio' => 17.00, 'existencias' => 30, 'categoria_id' => $snacks->id],
            ['codigo' => 'SNK-002', 'nombre' => 'Doritos Nacho',      'precio' => 19.00, 'existencias' => 25, 'categoria_id' => $snacks->id],
            ['codigo' => 'SNK-003', 'nombre' => 'Galletas Emperador', 'precio' => 14.00, 'existencias' => 0,  'categoria_id' => $snacks->id],
            ['codigo' => 'ABA-001', 'nombre' => 'Arroz 1kg',          'precio' => 28.00, 'existencias' => 40, 'categoria_id' => $abarrotes->id],
            ['codigo' => 'ABA-002', 'nombre' => 'Frijol 1kg',         'precio' => 32.00, 'existencias' => 35, 'categoria_id' => $abarrotes->id],
            ['codigo' => 'ABA-003', 'nombre' => 'Aceite 1L',          'precio' => 38.00, 'existencias' => 5,  'categoria_id' => $abarrotes->id],
            ['codigo' => 'LIM-001', 'nombre' => 'Jabón Zote',         'precio' => 16.00, 'existencias' => 22, 'categoria_id' => $limpieza->id],
            ['codigo' => 'LIM-002', 'nombre' => 'Cloro 1L',           'precio' => 24.00, 'existencias' => 18, 'categoria_id' => $limpieza->id],
            ['codigo' => 'LIM-003', 'nombre' => 'Papel Higiénico 4p', 'precio' => 35.00, 'existencias' => 27, 'categoria_id' => $limpieza->id],
        ];

        foreach ($productos as $p) {
            Producto::updateOrCreate(['codigo' => $p['codigo']], $p);
        }
    }
}
