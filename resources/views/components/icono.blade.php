@props(['n', 'class' => 'ic-svg'])

@php
$rutas = [
    'panel'      => '<rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/>',
    'venta'      => '<circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M2 3h2l2.2 11.4a2 2 0 0 0 2 1.6h8.6a2 2 0 0 0 2-1.6L21 7H6"/>',
    'caja'       => '<path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 7v10l9 4 9-4V7"/><path d="M12 11v10"/>',
    'mas'        => '<path d="M12 4v16M4 12h16"/>',
    'recibo'     => '<path d="M6 2h12v19l-2.5-1.6L13 21l-2.5-1.6L8 21l-2-19z"/><path d="M9 7h6M9 11h6M9 15h4"/>',
    'moneda'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v10M9.5 9.3c0-1.3 1.1-2.3 2.5-2.3s2.5.8 2.5 1.9c0 2.6-5 1.6-5 4.4 0 1.1 1.1 1.9 2.5 1.9s2.5-1 2.5-2.3"/>',
    'alerta'     => '<path d="M12 3 2 20h20L12 3z"/><path d="M12 10v4M12 17h.01"/>',
    'check'      => '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.6 2.6L16 9.6"/>',
    'check-bare' => '<path d="M4 12.5l4.5 4.5L20 6"/>',
    'imagen'     => '<rect x="3" y="4" width="18" height="16" rx="1"/><circle cx="8.5" cy="9.5" r="1.6"/><path d="M21 16l-5.5-5.5a1.8 1.8 0 0 0-2.6 0L4 19"/>',
    'imprimir'   => '<path d="M6 9V3h12v6"/><rect x="4" y="9" width="16" height="8" rx="1"/><path d="M6 17v4h12v-4"/>',
    'cerrar'     => '<path d="M5 5l14 14M19 5L5 19"/>',
    'buscar'     => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="M20 20l-4.8-4.8"/>',
    'editar'     => '<path d="M4 17.25V20h2.75L20 6.75 17.25 4 4 17.25z"/>',
    'borrar'     => '<path d="M5 7h14M9 7V4h6v3M7 7l1 13h8l1-13"/>',
    'flecha-izq' => '<path d="M19 12H5M11 5l-6 7 6 7"/>',
    'usuario'    => '<circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-6 8-6s8 2 8 6"/>',
    'salir'      => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5M21 12H9"/>',
    'tarjeta'    => '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 10h19M6 15h4"/>',
    'menos'      => '<path d="M4 12h16"/>',
    'paquete'    => '<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/><path d="M12 21v-9.5M4 7.5l8 4.5 8-4.5"/>',
    'punta'      => '<path d="M9 5l7 7-7 7"/>',
    'sol'        => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2.5M12 19.5V22M4.2 4.2l1.8 1.8M17.9 17.9l1.8 1.8M2 12h2.5M19.5 12H22M4.2 19.8l1.8-1.8M17.9 6.1l1.8-1.8"/>',
    'luna'       => '<path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8z"/>',
    'filtro'     => '<path d="M4 5h16M7 12h10M10 19h4"/>',
    'descargar'  => '<path d="M12 3v12M7 11l5 5 5-5"/><path d="M5 20h14"/>',
];
$d = $rutas[$n] ?? $rutas['check'];
@endphp
<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $d !!}</svg>
