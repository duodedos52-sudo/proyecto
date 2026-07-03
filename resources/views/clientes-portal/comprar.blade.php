@extends('clientes-portal.plantilla')

@section('titulo', 'Comprar')
@section('subtitulo', 'Paga con tu saldo o tu tarjeta de crédito')

@section('contenido')
<div class="pos">
    {{-- Catálogo --}}
    <div>
        <form method="GET" action="{{ route('clientes-portal.comprar') }}" class="pos-search flex gap">
            <input type="text" name="q" value="{{ $busqueda }}" placeholder="Buscar producto por nombre o código…"
                   style="flex:1;padding:10px 13px;border:1.5px solid var(--borde-fuerte);border-radius:var(--radius-sm);font-size:14.5px;font-family:inherit;">
            <button class="btn btn-primary" type="submit"><x-icono n="buscar" /> Buscar</button>
        </form>

        @if ($productos->isEmpty())
            <div class="card empty-state"><x-icono n="paquete" />No hay productos disponibles con existencias.</div>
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
        <h3><x-icono n="venta" /> Tu compra</h3>

        <div style="padding:14px 20px;border-bottom:1px solid var(--borde);font-size:12.5px;color:var(--texto-suave);display:flex;justify-content:space-between;gap:10px;">
            <span>Débito: <b style="color:var(--texto);">${{ number_format($cliente->saldo, 2) }}</b></span>
            <span>Crédito: <b style="color:var(--texto);">${{ number_format($cliente->creditoDisponible(), 2) }}</b></span>
        </div>

        <div class="cart-items" id="carrito-items">
            <div class="cart-empty">Toca un producto para agregarlo a tu compra.</div>
        </div>
        <div class="cart-foot">
            <div class="line"><span>Subtotal</span><span id="f-subtotal">$0.00</span></div>
            <div class="line"><span>IVA (16%)</span><span id="f-impuesto">$0.00</span></div>
            <div class="total"><span>Total</span><span id="f-total">$0.00</span></div>
            <div id="alerta-credito" class="alert alert-error" style="display:none;margin-bottom:12px;"><x-icono n="alerta" /><span></span></div>
            <button class="btn btn-primary btn-block btn-lg" id="btn-cobrar" onclick="abrirModal()" disabled>
                Pagar con mi cuenta
            </button>
        </div>
    </div>
</div>

{{-- Ventana modal de confirmación --}}
<div class="modal-overlay" id="modal">
    <div class="modal">
        <div class="modal-head">
            <div class="mi"><x-icono n="check-bare" /></div>
            <div>
                <h3>Confirmar compra</h3>
                <p>Elige cómo quieres pagar.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('clientes-portal.comprar.confirmar') }}" id="form-venta">
            @csrf
            <div class="modal-body">
                <div class="modal-summary">
                    <div class="line"><span id="m-conteo">0 artículos</span><span id="m-subtotal">$0.00</span></div>
                    <div class="line"><span>IVA (16%)</span><span id="m-impuesto">$0.00</span></div>
                    <div class="line total"><span>Total a pagar</span><span id="m-total">$0.00</span></div>
                </div>

                <div style="margin-top:16px;display:grid;gap:10px;">
                    <span style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:var(--texto-suave);">Método de pago</span>
                    <label style="display:flex;align-items:flex-start;gap:12px;padding:12px 14px;border:1.5px solid var(--borde-fuerte);border-radius:var(--radius-sm);cursor:pointer;">
                        <input type="radio" name="metodo" value="Débito" checked style="width:auto;margin-top:2px;">
                        <span style="flex:1;">
                            <b style="display:block;">Débito (saldo)</b>
                            <small style="color:var(--texto-suave);">Usa tu saldo disponible: <b id="pm-saldo"></b></small>
                        </span>
                    </label>
                    <label style="display:flex;align-items:flex-start;gap:12px;padding:12px 14px;border:1.5px solid var(--borde-fuerte);border-radius:var(--radius-sm);cursor:pointer;{{ $cliente->tarjeta_credito_activa ? '' : 'opacity:.55;' }}">
                        <input type="radio" name="metodo" value="Crédito" style="width:auto;margin-top:2px;" @unless($cliente->tarjeta_credito_activa) disabled @endunless>
                        <span style="flex:1;">
                            <b style="display:block;">Crédito (tarjeta)</b>
                            <small style="color:var(--texto-suave);" id="pm-credito-texto"></small>
                        </span>
                    </label>
                </div>

                <div id="pago-error" class="alert alert-error" style="display:none;margin-top:12px;"><x-icono n="alerta" /><span></span></div>
                <div id="articulos-ocultos"></div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" onclick="cerrarModal()">Cancelar</button>
                <button type="submit" class="btn btn-primary" id="btn-confirmar">Confirmar compra</button>
            </div>
        </form>
    </div>
</div>

<script>
    const TASA_IVA = 0.16;
    const SALDO = {{ $cliente->saldo }};                          // dinero de débito
    const CREDITO_DISPONIBLE = {{ $cliente->creditoDisponible() }}; // crédito libre (límite - usado)
    const TARJETA_ACTIVA = {{ $cliente->tarjeta_credito_activa ? 'true' : 'false' }};
    let carrito = {};

    const fmt = n => '$' + n.toLocaleString('es-MX', {minimumFractionDigits: 2, maximumFractionDigits: 2});

    const escapeHtml = texto => String(texto).replace(/[&<>"']/g, c => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    })[c]);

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

    const svgMas = '<svg class="ic-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 4v16M4 12h16"/></svg>';
    const svgMenos = '<svg class="ic-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 12h16"/></svg>';

    function dibujar() {
        const caja = document.getElementById('carrito-items');
        const items = Object.values(carrito);
        if (items.length === 0) {
            caja.innerHTML = '<div class="cart-empty">Toca un producto para agregarlo a tu compra.</div>';
        } else {
            caja.innerHTML = items.map(i => `
                <div class="cart-row">
                    <div class="ci-name">${escapeHtml(i.nombre)}<small>${fmt(i.precio)} c/u</small></div>
                    <div class="qty">
                        <button type="button" onclick="cambiarCantidad(${i.id}, -1)">${svgMenos}</button>
                        <span>${i.cantidad}</span>
                        <button type="button" onclick="cambiarCantidad(${i.id}, 1)">${svgMas}</button>
                    </div>
                    <div class="ci-sub">${fmt(i.precio * i.cantidad)}</div>
                </div>`).join('');
        }
        const t = totales();
        document.getElementById('f-subtotal').textContent = fmt(t.subtotal);
        document.getElementById('f-impuesto').textContent = fmt(t.impuesto);
        document.getElementById('f-total').textContent = fmt(t.total);

        const alcanza = SALDO >= t.total || (TARJETA_ACTIVA && CREDITO_DISPONIBLE >= t.total);
        const aviso = document.getElementById('alerta-credito');
        if (items.length > 0 && !alcanza) {
            aviso.querySelector('span').textContent = `No te alcanza: débito ${fmt(SALDO)}, crédito ${fmt(CREDITO_DISPONIBLE)}, total ${fmt(t.total)}.`;
            aviso.style.display = 'flex';
        } else {
            aviso.style.display = 'none';
        }

        document.getElementById('btn-cobrar').disabled = items.length === 0 || !alcanza;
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

        // Prepara el selector de método de pago
        document.getElementById('pm-saldo').textContent = fmt(SALDO);
        document.getElementById('pm-credito-texto').textContent = TARJETA_ACTIVA
            ? 'Crédito disponible: ' + fmt(CREDITO_DISPONIBLE) + '. No toca tu saldo de débito.'
            : 'No tienes tarjeta de crédito activa.';

        const rDeb  = document.querySelector('input[name=metodo][value="Débito"]');
        const rCred = document.querySelector('input[name=metodo][value="Crédito"]');
        if (SALDO >= t.total)      rDeb.checked = true;
        else if (TARJETA_ACTIVA)   rCred.checked = true;
        validarMetodo();

        document.getElementById('modal').classList.add('open');
    }

    function validarMetodo() {
        const t = totales();
        const sel = document.querySelector('input[name=metodo]:checked');
        const metodo = sel ? sel.value : 'Débito';
        const err = document.getElementById('pago-error');
        let ok = false, msg = '';

        if (metodo === 'Débito') {
            ok = SALDO >= t.total;
            if (!ok) msg = `Tu saldo (${fmt(SALDO)}) no alcanza para el total ${fmt(t.total)}. Elige crédito.`;
        } else {
            if (!TARJETA_ACTIVA) { msg = 'No tienes tarjeta de crédito activa.'; }
            else {
                ok = CREDITO_DISPONIBLE >= t.total;
                if (!ok) msg = `Crédito insuficiente. Disponible: ${fmt(CREDITO_DISPONIBLE)}.`;
            }
        }

        err.style.display = ok ? 'none' : 'flex';
        if (!ok) err.querySelector('span').textContent = msg;
        document.getElementById('btn-confirmar').disabled = !ok;
    }

    function cerrarModal() { document.getElementById('modal').classList.remove('open'); }

    document.querySelectorAll('input[name=metodo]').forEach(r => r.addEventListener('change', validarMetodo));

    document.getElementById('modal').addEventListener('click', e => {
        if (e.target.id === 'modal') cerrarModal();
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') cerrarModal(); });
</script>
@endsection
