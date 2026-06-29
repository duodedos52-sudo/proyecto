@extends('plantilla')

@section('titulo', 'Punto de venta')
@section('subtitulo', 'Selecciona productos y confirma la venta')

@section('contenido')
<div class="pos">
    {{-- Catálogo --}}
    <div>
        <form method="GET" action="{{ route('ventas.nueva') }}" class="pos-search flex gap">
            <input type="text" name="q" value="{{ $busqueda }}" placeholder="Buscar producto por nombre o código…"
                   style="flex:1;padding:11px 14px;border:1px solid var(--line-strong);border-radius:12px;font-size:15px;font-family:inherit;">
            <button class="btn btn-primary" type="submit">Buscar</button>
        </form>

        @if ($productos->isEmpty())
            <div class="card empty-state"><div class="e-ic">📦</div>No hay productos disponibles con existencias.</div>
        @else
            <div class="pos-grid">
                @foreach ($productos as $producto)
                    <button type="button" class="prod-card"
                            onclick='agregarAlCarrito(@json($producto->id), @json($producto->nombre), @json($producto->codigo), {{ $producto->precio }}, {{ $producto->existencias }})'>
                        <img class="img" src="{{ $producto->url_imagen }}" alt="">
                        <div class="body">
                            <div class="name">{{ $producto->nombre }}</div>
                            <div class="meta">
                                <span class="price">${{ number_format($producto->precio, 2) }}</span>
                                <span class="stock">{{ $producto->existencias }} uds</span>
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Carrito --}}
    <div class="cart">
        <h3>🛒 Venta actual</h3>
        <div class="cart-items" id="carrito-items">
            <div class="cart-empty" id="carrito-vacio">Toca un producto para agregarlo a la venta.</div>
        </div>
        <div class="cart-foot">
            <div class="line"><span>Subtotal</span><span id="f-subtotal">$0.00</span></div>
            <div class="line"><span>IVA (16%)</span><span id="f-impuesto">$0.00</span></div>
            <div class="total"><span>Total</span><span id="f-total">$0.00</span></div>
            <button class="btn btn-primary btn-block btn-lg" id="btn-cobrar" onclick="abrirModal()" disabled>
                Cobrar
            </button>
        </div>
    </div>
</div>

{{-- Ventana modal de confirmación --}}
<div class="modal-overlay" id="modal">
    <div class="modal">
        <div class="modal-head">
            <div class="mi">✓</div>
            <h3>Confirmar venta</h3>
            <p>Revisa los datos antes de registrar la venta.</p>
        </div>
        <form method="POST" action="{{ route('ventas.guardar') }}" id="form-venta">
            @csrf
            <div class="modal-body">
                <div class="form-grid" style="margin-bottom:16px;">
                    <div class="field">
                        <label>Cliente (opcional)</label>
                        <input type="text" name="cliente" placeholder="Público general">
                    </div>
                    <div class="field">
                        <label>Método de pago</label>
                        <select name="metodo_pago">
                            <option value="Efectivo">Efectivo</option>
                            <option value="Tarjeta">Tarjeta</option>
                            <option value="Transferencia">Transferencia</option>
                        </select>
                    </div>
                </div>
                <div class="modal-summary">
                    <div class="line"><span id="m-conteo">0 artículos</span><span id="m-subtotal">$0.00</span></div>
                    <div class="line"><span>IVA (16%)</span><span id="m-impuesto">$0.00</span></div>
                    <div class="line total"><span>Total a pagar</span><span id="m-total">$0.00</span></div>
                </div>
                <div id="articulos-ocultos"></div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" onclick="cerrarModal()">Cancelar</button>
                <button type="submit" class="btn btn-primary">Confirmar venta</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const TASA_IVA = 0.16;
    let carrito = {}; // id -> {id, nombre, codigo, precio, existencias, cantidad}

    const fmt = n => '$' + n.toLocaleString('es-MX', {minimumFractionDigits: 2, maximumFractionDigits: 2});

    function agregarAlCarrito(id, nombre, codigo, precio, existencias) {
        if (carrito[id]) {
            if (carrito[id].cantidad < existencias) carrito[id].cantidad++;
        } else {
            carrito[id] = {id, nombre, codigo, precio, existencias, cantidad: 1};
        }
        dibujar();
    }

    function cambiarCantidad(id, delta) {
        if (!carrito[id]) return;
        carrito[id].cantidad += delta;
        if (carrito[id].cantidad <= 0) delete carrito[id];
        else if (carrito[id].cantidad > carrito[id].existencias) carrito[id].cantidad = carrito[id].existencias;
        dibujar();
    }

    function totales() {
        let subtotal = 0, conteo = 0;
        Object.values(carrito).forEach(i => { subtotal += i.precio * i.cantidad; conteo += i.cantidad; });
        const impuesto = Math.round(subtotal * TASA_IVA * 100) / 100;
        return {subtotal, impuesto, total: subtotal + impuesto, conteo};
    }

    function dibujar() {
        const caja = document.getElementById('carrito-items');
        const items = Object.values(carrito);
        if (items.length === 0) {
            caja.innerHTML = '<div class="cart-empty">Toca un producto para agregarlo a la venta.</div>';
        } else {
            caja.innerHTML = items.map(i => `
                <div class="cart-row">
                    <div class="ci-name">${i.nombre}<small>${fmt(i.precio)} c/u</small></div>
                    <div class="qty">
                        <button type="button" onclick="cambiarCantidad(${i.id}, -1)">−</button>
                        <span>${i.cantidad}</span>
                        <button type="button" onclick="cambiarCantidad(${i.id}, 1)">+</button>
                    </div>
                    <div class="ci-sub">${fmt(i.precio * i.cantidad)}</div>
                </div>`).join('');
        }
        const t = totales();
        document.getElementById('f-subtotal').textContent = fmt(t.subtotal);
        document.getElementById('f-impuesto').textContent = fmt(t.impuesto);
        document.getElementById('f-total').textContent = fmt(t.total);
        document.getElementById('btn-cobrar').disabled = items.length === 0;
    }

    function abrirModal() {
        const t = totales();
        if (t.conteo === 0) return;
        document.getElementById('m-conteo').textContent = t.conteo + (t.conteo === 1 ? ' artículo' : ' artículos');
        document.getElementById('m-subtotal').textContent = fmt(t.subtotal);
        document.getElementById('m-impuesto').textContent = fmt(t.impuesto);
        document.getElementById('m-total').textContent = fmt(t.total);

        const ocultos = document.getElementById('articulos-ocultos');
        ocultos.innerHTML = Object.values(carrito).map((i, idx) => `
            <input type="hidden" name="articulos[${idx}][id]" value="${i.id}">
            <input type="hidden" name="articulos[${idx}][cantidad]" value="${i.cantidad}">`).join('');

        document.getElementById('modal').classList.add('open');
    }

    function cerrarModal() { document.getElementById('modal').classList.remove('open'); }

    document.getElementById('modal').addEventListener('click', e => {
        if (e.target.id === 'modal') cerrarModal();
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') cerrarModal(); });
</script>
@endpush
