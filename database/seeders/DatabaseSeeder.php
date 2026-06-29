<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Usuario de acceso
        User::updateOrCreate(
            ['email' => 'admin@pos.com'],
            ['name' => 'Administrador', 'password' => Hash::make('password')]
        );

        // Categorías
        $bebidas   = Category::firstOrCreate(['name' => 'Bebidas'], ['description' => 'Refrescos, agua y jugos']);
        $snacks    = Category::firstOrCreate(['name' => 'Snacks'], ['description' => 'Frituras y dulces']);
        $abarrotes = Category::firstOrCreate(['name' => 'Abarrotes'], ['description' => 'Productos básicos']);
        $limpieza  = Category::firstOrCreate(['name' => 'Limpieza'], ['description' => 'Artículos de aseo']);

        // Productos de ejemplo
        $products = [
            ['code' => 'BEB-001', 'name' => 'Coca-Cola 600ml',    'price' => 18.00, 'stock' => 48, 'category_id' => $bebidas->id],
            ['code' => 'BEB-002', 'name' => 'Agua Ciel 1L',       'price' => 12.00, 'stock' => 60, 'category_id' => $bebidas->id],
            ['code' => 'BEB-003', 'name' => 'Jugo Del Valle',     'price' => 15.50, 'stock' => 3,  'category_id' => $bebidas->id],
            ['code' => 'SNK-001', 'name' => 'Sabritas Original',  'price' => 17.00, 'stock' => 30, 'category_id' => $snacks->id],
            ['code' => 'SNK-002', 'name' => 'Doritos Nacho',      'price' => 19.00, 'stock' => 25, 'category_id' => $snacks->id],
            ['code' => 'SNK-003', 'name' => 'Galletas Emperador', 'price' => 14.00, 'stock' => 0,  'category_id' => $snacks->id],
            ['code' => 'ABA-001', 'name' => 'Arroz 1kg',          'price' => 28.00, 'stock' => 40, 'category_id' => $abarrotes->id],
            ['code' => 'ABA-002', 'name' => 'Frijol 1kg',         'price' => 32.00, 'stock' => 35, 'category_id' => $abarrotes->id],
            ['code' => 'ABA-003', 'name' => 'Aceite 1L',          'price' => 38.00, 'stock' => 5,  'category_id' => $abarrotes->id],
            ['code' => 'LIM-001', 'name' => 'Jabón Zote',         'price' => 16.00, 'stock' => 22, 'category_id' => $limpieza->id],
            ['code' => 'LIM-002', 'name' => 'Cloro 1L',           'price' => 24.00, 'stock' => 18, 'category_id' => $limpieza->id],
            ['code' => 'LIM-003', 'name' => 'Papel Higiénico 4p', 'price' => 35.00, 'stock' => 27, 'category_id' => $limpieza->id],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(['code' => $p['code']], $p);
        }
    }
}
