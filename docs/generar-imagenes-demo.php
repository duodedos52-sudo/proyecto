<?php
/**
 * Genera imagenes SVG propias (sin depender de internet ni de marcas registradas)
 * para los 12 productos de ejemplo. Uso:
 *   php docs/generar-imagenes-demo.php
 * Las guarda directamente en public/uploads/productos/{CODIGO}.svg
 */

$iconos = [
    'botella' => '<path d="M85 20h30v22l14 18v110a8 8 0 0 1-8 8H79a8 8 0 0 1-8-8V60l14-18V20z" fill="none" stroke="#ffffff" stroke-width="5"/><rect x="80" y="14" width="40" height="10" rx="3" fill="#ffffff"/><line x1="71" y1="95" x2="129" y2="95" stroke="#ffffff" stroke-width="3" opacity=".6"/>',
    'bolsa'   => '<path d="M55 60l8-30h74l8 30" fill="none" stroke="#ffffff" stroke-width="5"/><path d="M50 60h100l-8 110a10 10 0 0 1-10 10H68a10 10 0 0 1-10-10L50 60z" fill="none" stroke="#ffffff" stroke-width="5"/><line x1="58" y1="90" x2="142" y2="90" stroke="#ffffff" stroke-width="3" opacity=".6"/>',
    'saco'    => '<path d="M60 35h80l12 25-10 95a12 12 0 0 1-12 11H70a12 12 0 0 1-12-11L48 60z" fill="none" stroke="#ffffff" stroke-width="5"/><path d="M60 35c0-12 9-20 40-20s40 8 40 20" fill="none" stroke="#ffffff" stroke-width="5"/><line x1="55" y1="100" x2="145" y2="100" stroke="#ffffff" stroke-width="3" opacity=".6"/>',
    'spray'   => '<rect x="75" y="55" width="50" height="120" rx="8" fill="none" stroke="#ffffff" stroke-width="5"/><rect x="92" y="35" width="16" height="22" fill="none" stroke="#ffffff" stroke-width="5"/><path d="M108 40h22l8-10" fill="none" stroke="#ffffff" stroke-width="5" stroke-linecap="round"/><line x1="80" y1="110" x2="120" y2="110" stroke="#ffffff" stroke-width="3" opacity=".6"/>',
];

$colores = [
    'Bebidas'   => ['#0d3fc4', '#1559ff'],
    'Snacks'    => ['#b1690a', '#e08a1f'],
    'Abarrotes' => ['#15824b', '#1ea861'],
    'Limpieza'  => ['#0d6e8c', '#159fc9'],
];

$iconoPorCategoria = [
    'Bebidas'   => 'botella',
    'Snacks'    => 'bolsa',
    'Abarrotes' => 'saco',
    'Limpieza'  => 'spray',
];

$productos = [
    ['BEB-001', 'Coca-Cola 600ml',      'Bebidas'],
    ['BEB-002', 'Agua Ciel 1L',         'Bebidas'],
    ['BEB-003', 'Jugo Del Valle',       'Bebidas'],
    ['BEB-004', 'Sprite 600ml',         'Bebidas'],
    ['BEB-005', 'Fanta Naranja 600ml',  'Bebidas'],
    ['BEB-006', 'Powerade Mora 500ml',  'Bebidas'],
    ['BEB-007', 'Boing Mango 500ml',    'Bebidas'],
    ['BEB-008', 'Red Bull 250ml',       'Bebidas'],
    ['BEB-009', 'Topo Chico 355ml',     'Bebidas'],
    ['BEB-010', 'Cafe La Costena 200g', 'Bebidas'],
    ['SNK-001', 'Sabritas Original',    'Snacks'],
    ['SNK-002', 'Doritos Nacho',        'Snacks'],
    ['SNK-003', 'Galletas Emperador',   'Snacks'],
    ['SNK-004', 'Cheetos Torciditos',   'Snacks'],
    ['SNK-005', 'Ruffles Queso',        'Snacks'],
    ['SNK-006', 'Cacahuates Japoneses', 'Snacks'],
    ['SNK-007', 'Chocolate Carlos V',   'Snacks'],
    ['SNK-008', 'Mazapan De la Rosa',   'Snacks'],
    ['SNK-009', 'Gansito Marinela',     'Snacks'],
    ['SNK-010', 'Paleta Payaso',        'Snacks'],
    ['ABA-001', 'Arroz 1kg',            'Abarrotes'],
    ['ABA-002', 'Frijol 1kg',           'Abarrotes'],
    ['ABA-003', 'Aceite 1L',            'Abarrotes'],
    ['ABA-004', 'Azucar 1kg',           'Abarrotes'],
    ['ABA-005', 'Sal La Fina 1kg',      'Abarrotes'],
    ['ABA-006', 'Pasta Sopa Moderna',   'Abarrotes'],
    ['ABA-007', 'Atun Dolores lata',    'Abarrotes'],
    ['ABA-008', 'Frijoles La Costena',  'Abarrotes'],
    ['ABA-009', 'Maseca 1kg',           'Abarrotes'],
    ['ABA-010', 'Leche Lala 1L',        'Abarrotes'],
    ['LIM-001', 'Jabon Zote',           'Limpieza'],
    ['LIM-002', 'Cloro 1L',             'Limpieza'],
    ['LIM-003', 'Papel Higienico 4p',   'Limpieza'],
    ['LIM-004', 'Fabuloso 1L',          'Limpieza'],
    ['LIM-005', 'Pinol 1L',             'Limpieza'],
    ['LIM-006', 'Detergente Roma 1kg',  'Limpieza'],
    ['LIM-007', 'Suavitel 1L',          'Limpieza'],
    ['LIM-008', 'Escoba Perico',        'Limpieza'],
    ['LIM-009', 'Servilletas Petalo',   'Limpieza'],
    ['LIM-010', 'Detergente Ariel 1kg', 'Limpieza'],
];

$dirSalida = __DIR__ . '/../public/uploads/productos';
if (! is_dir($dirSalida)) {
    mkdir($dirSalida, 0755, true);
}

foreach ($productos as [$codigo, $nombre, $categoria]) {
    [$c1, $c2] = $colores[$categoria];
    $icono = $iconos[$iconoPorCategoria[$categoria]];
    $nombreEscapado = htmlspecialchars($nombre, ENT_QUOTES);

    $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 200 200">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$c1}"/>
      <stop offset="100%" stop-color="{$c2}"/>
    </linearGradient>
  </defs>
  <rect width="200" height="200" fill="url(#g)"/>
  <g transform="translate(0,-10)">{$icono}</g>
  <rect x="0" y="166" width="200" height="34" fill="rgba(0,0,0,.28)"/>
  <text x="100" y="186" font-family="Segoe UI, Arial, sans-serif" font-size="13" font-weight="700" fill="#ffffff" text-anchor="middle">{$nombreEscapado}</text>
</svg>
SVG;

    file_put_contents("{$dirSalida}/{$codigo}.svg", $svg);
    echo "Generado: {$codigo}.svg\n";
}
