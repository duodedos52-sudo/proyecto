<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\DetalleVenta;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Cuentas de staff (rol admin/empleado)
        Usuario::updateOrCreate(
            ['email' => 'admin@pos.com'],
            ['nombre' => 'Administrador', 'rol' => 'admin', 'contrasena' => Hash::make('password')]
        );
        Usuario::updateOrCreate(
            ['email' => 'empleado@pos.com'],
            ['nombre' => 'Empleado Demo', 'rol' => 'empleado', 'contrasena' => Hash::make('password')]
        );

        // Categorías
        $bebidas   = Categoria::firstOrCreate(['nombre' => 'Bebidas'], ['descripcion' => 'Refrescos, agua y jugos']);
        $snacks    = Categoria::firstOrCreate(['nombre' => 'Snacks'], ['descripcion' => 'Frituras y dulces']);
        $abarrotes = Categoria::firstOrCreate(['nombre' => 'Abarrotes'], ['descripcion' => 'Productos básicos']);
        $limpieza  = Categoria::firstOrCreate(['nombre' => 'Limpieza'], ['descripcion' => 'Artículos de aseo']);

        // Productos de ejemplo (con imagen propia generada en docs/generar-imagenes-demo.php)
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

            // Bebidas
            ['codigo' => 'BEB-004', 'nombre' => 'Sprite 600ml',        'precio' => 18.00, 'existencias' => 40, 'categoria_id' => $bebidas->id],
            ['codigo' => 'BEB-005', 'nombre' => 'Fanta Naranja 600ml', 'precio' => 18.00, 'existencias' => 36, 'categoria_id' => $bebidas->id],
            ['codigo' => 'BEB-006', 'nombre' => 'Powerade Mora 500ml', 'precio' => 20.00, 'existencias' => 28, 'categoria_id' => $bebidas->id],
            ['codigo' => 'BEB-007', 'nombre' => 'Boing Mango 500ml',   'precio' => 14.00, 'existencias' => 45, 'categoria_id' => $bebidas->id],
            ['codigo' => 'BEB-008', 'nombre' => 'Red Bull 250ml',      'precio' => 42.00, 'existencias' => 20, 'categoria_id' => $bebidas->id],
            ['codigo' => 'BEB-009', 'nombre' => 'Topo Chico 355ml',    'precio' => 16.00, 'existencias' => 30, 'categoria_id' => $bebidas->id],
            ['codigo' => 'BEB-010', 'nombre' => 'Café La Costeña 200g','precio' => 78.00, 'existencias' => 15, 'categoria_id' => $bebidas->id],

            // Snacks
            ['codigo' => 'SNK-004', 'nombre' => 'Cheetos Torciditos',  'precio' => 17.00, 'existencias' => 33, 'categoria_id' => $snacks->id],
            ['codigo' => 'SNK-005', 'nombre' => 'Ruffles Queso',       'precio' => 19.00, 'existencias' => 26, 'categoria_id' => $snacks->id],
            ['codigo' => 'SNK-006', 'nombre' => 'Cacahuates Japoneses','precio' => 15.00, 'existencias' => 40, 'categoria_id' => $snacks->id],
            ['codigo' => 'SNK-007', 'nombre' => 'Chocolate Carlos V',  'precio' => 12.00, 'existencias' => 50, 'categoria_id' => $snacks->id],
            ['codigo' => 'SNK-008', 'nombre' => 'Mazapán De la Rosa',  'precio' =>  8.00, 'existencias' => 60, 'categoria_id' => $snacks->id],
            ['codigo' => 'SNK-009', 'nombre' => 'Gansito Marinela',    'precio' => 16.00, 'existencias' => 24, 'categoria_id' => $snacks->id],
            ['codigo' => 'SNK-010', 'nombre' => 'Paleta Payaso',       'precio' => 14.00, 'existencias' => 38, 'categoria_id' => $snacks->id],

            // Abarrotes
            ['codigo' => 'ABA-004', 'nombre' => 'Azúcar 1kg',          'precio' => 30.00, 'existencias' => 35, 'categoria_id' => $abarrotes->id],
            ['codigo' => 'ABA-005', 'nombre' => 'Sal La Fina 1kg',     'precio' => 18.00, 'existencias' => 42, 'categoria_id' => $abarrotes->id],
            ['codigo' => 'ABA-006', 'nombre' => 'Pasta Sopa La Moderna','precio' => 10.00,'existencias' => 55, 'categoria_id' => $abarrotes->id],
            ['codigo' => 'ABA-007', 'nombre' => 'Atún Dolores lata',   'precio' => 22.00, 'existencias' => 30, 'categoria_id' => $abarrotes->id],
            ['codigo' => 'ABA-008', 'nombre' => 'Frijoles La Costeña', 'precio' => 18.00, 'existencias' => 28, 'categoria_id' => $abarrotes->id],
            ['codigo' => 'ABA-009', 'nombre' => 'Maseca 1kg',          'precio' => 24.00, 'existencias' => 33, 'categoria_id' => $abarrotes->id],
            ['codigo' => 'ABA-010', 'nombre' => 'Leche Lala 1L',       'precio' => 26.00, 'existencias' => 4,  'categoria_id' => $abarrotes->id],

            // Limpieza
            ['codigo' => 'LIM-004', 'nombre' => 'Fabuloso 1L',         'precio' => 28.00, 'existencias' => 25, 'categoria_id' => $limpieza->id],
            ['codigo' => 'LIM-005', 'nombre' => 'Pinol 1L',           'precio' => 30.00, 'existencias' => 22, 'categoria_id' => $limpieza->id],
            ['codigo' => 'LIM-006', 'nombre' => 'Detergente Roma 1kg', 'precio' => 22.00, 'existencias' => 30, 'categoria_id' => $limpieza->id],
            ['codigo' => 'LIM-007', 'nombre' => 'Suavitel 1L',         'precio' => 32.00, 'existencias' => 20, 'categoria_id' => $limpieza->id],
            ['codigo' => 'LIM-008', 'nombre' => 'Escoba Perico',       'precio' => 55.00, 'existencias' => 12, 'categoria_id' => $limpieza->id],
            ['codigo' => 'LIM-009', 'nombre' => 'Servilletas Pétalo',  'precio' => 18.00, 'existencias' => 40, 'categoria_id' => $limpieza->id],
            ['codigo' => 'LIM-010', 'nombre' => 'Detergente Ariel 1kg','precio' => 45.00, 'existencias' => 3,  'categoria_id' => $limpieza->id],
        ];

        foreach ($productos as &$p) {
            $p['imagen'] = $this->imagenDeProducto($p['codigo']);
        }
        unset($p);

        foreach ($productos as $p) {
            Producto::updateOrCreate(['codigo' => $p['codigo']], $p);
        }

        // Cuentas de cliente (saldo y crédito). Algunas con cuenta propia (correo verificado).
        $clientes = [
            ['nombre' => 'Mostrador / Público general', 'tarjeta_credito_activa' => true,  'limite_credito' => 10000, 'saldo' => 0],
            ['nombre' => 'María Hernández',     'email' => 'maria.hernandez@example.com',  'tarjeta_credito_activa' => true,  'limite_credito' => 10000, 'saldo' => 250],
            ['nombre' => 'Juan Pérez',          'email' => 'juan.perez@example.com',       'tarjeta_credito_activa' => true,  'limite_credito' => 10000, 'saldo' => 300, 'credito_usado' => 1200],
            ['nombre' => 'Laura Gómez',         'email' => 'laura.gomez@example.com',      'tarjeta_credito_activa' => true,  'limite_credito' => 20000, 'saldo' => 1200],
            ['nombre' => 'Carlos Ramírez',      'tarjeta_credito_activa' => false, 'limite_credito' => 0,     'saldo' => 80],
            ['nombre' => 'Ana Torres',          'email' => 'ana.torres@example.com',       'tarjeta_credito_activa' => false, 'limite_credito' => 0,     'saldo' => 500],
            ['nombre' => 'Roberto Díaz',        'tarjeta_credito_activa' => true,  'limite_credito' => 30000, 'saldo' => 0,   'credito_usado' => 2500],
            ['nombre' => 'Sofía Castillo',      'email' => 'sofia.castillo@example.com',   'tarjeta_credito_activa' => true,  'limite_credito' => 10000, 'saldo' => 0],
            ['nombre' => 'Miguel Ortiz',         'tarjeta_credito_activa' => false, 'limite_credito' => 0,     'saldo' => 150],
            ['nombre' => 'Patricia Flores',      'tarjeta_credito_activa' => true,  'limite_credito' => 50000, 'saldo' => 3000],
            ['nombre' => 'Diego Sánchez',         'tarjeta_credito_activa' => false, 'limite_credito' => 0,     'saldo' => 0],
            ['nombre' => 'Valeria Cruz',          'email' => 'valeria.cruz@example.com',    'tarjeta_credito_activa' => true,  'limite_credito' => 20000, 'saldo' => 600],
        ];

        foreach ($clientes as $c) {
            $c['rol'] = 'cliente';
            if (! empty($c['email'])) {
                $c['contrasena']          = Hash::make('password');
                $c['email_verificado_en'] = now();
            }
            Usuario::updateOrCreate(['nombre' => $c['nombre'], 'rol' => 'cliente'], $c);
        }

        $this->generarVentasDemo();
    }

    /** Genera ~100 ventas históricas con su detalle, repartidas en los últimos 90 días. */
    private function generarVentasDemo(): void
    {
        if (Venta::count() > 0) {
            return; // Evita duplicar si el seeder se vuelve a ejecutar sin migrate:fresh.
        }

        $productos        = Producto::all();
        $usuarioIds        = Usuario::whereIn('rol', ['admin', 'empleado'])->pluck('id')->all();
        $clientesConEmail  = Usuario::where('rol', 'cliente')->whereNotNull('email')->pluck('id')->all();
        $metodos           = ['Efectivo', 'Efectivo', 'Tarjeta', 'Tarjeta', 'Transferencia', 'Saldo'];

        for ($folio = 1; $folio <= 100; $folio++) {
            $fecha  = now()->subDays(random_int(0, 89))->setTime(random_int(9, 20), random_int(0, 59));
            $metodo = $metodos[array_rand($metodos)];

            $articulos = $productos->random(random_int(1, 3));

            $subtotal = 0;
            $lineas   = [];
            foreach ($articulos as $producto) {
                $cantidad = random_int(1, 4);
                $importe  = $producto->precio * $cantidad;
                $subtotal += $importe;
                $lineas[] = [
                    'producto'        => $producto,
                    'cantidad'        => $cantidad,
                    'precio_unitario' => $producto->precio,
                    'subtotal'        => $importe,
                ];
            }

            $impuesto = round($subtotal * 0.16, 2);
            $total    = $subtotal + $impuesto;

            $clienteId     = null;
            $nombreCliente = null;
            if ($metodo === 'Saldo' && ! empty($clientesConEmail)) {
                $clienteId     = $clientesConEmail[array_rand($clientesConEmail)];
                $nombreCliente = Usuario::find($clienteId)->nombre;
            }

            $venta = new Venta([
                'folio'       => 'V-' . str_pad((string) $folio, 6, '0', STR_PAD_LEFT),
                'usuario_id'  => $usuarioIds[array_rand($usuarioIds)],
                'cliente_id'  => $clienteId,
                'cliente'     => $nombreCliente,
                'subtotal'    => $subtotal,
                'impuesto'    => $impuesto,
                'total'       => $total,
                'metodo_pago' => $metodo,
            ]);
            $venta->created_at = $fecha;
            $venta->updated_at = $fecha;
            $venta->save();

            foreach ($lineas as $linea) {
                $detalle = new DetalleVenta([
                    'venta_id'        => $venta->id,
                    'producto_id'     => $linea['producto']->id,
                    'nombre_producto' => $linea['producto']->nombre,
                    'cantidad'        => $linea['cantidad'],
                    'precio_unitario' => $linea['precio_unitario'],
                    'subtotal'        => $linea['subtotal'],
                ]);
                $detalle->created_at = $fecha;
                $detalle->updated_at = $fecha;
                $detalle->save();
            }
        }
    }

    /**
     * Devuelve la ruta de la imagen del producto: usa la foto real
     * (jpg/png/webp/avif) si existe en public/uploads/productos, y si no,
     * el marcador SVG generado.
     */
    private function imagenDeProducto(string $codigo): string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp', 'avif'] as $ext) {
            if (file_exists(public_path("uploads/productos/{$codigo}.{$ext}"))) {
                return "uploads/productos/{$codigo}.{$ext}";
            }
        }

        return "uploads/productos/{$codigo}.svg";
    }
}
