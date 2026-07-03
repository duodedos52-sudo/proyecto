@extends('plantilla')

@section('titulo', 'Punto de venta')
@section('subtitulo', 'Selecciona productos y confirma la venta')

@section('contenido')
<div class="pos">
    {{-- Catálogo --}}
    <div>
        <form method="GET" action="{{ route('ventas.nueva') }}" class="pos-search flex gap">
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
        <h3><x-icono n="venta" /> Venta actual</h3>
        <div class="cart-items" id="carrito-items">
            <div class="cart-empty">Toca un producto para agregarlo a la venta.</div>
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
            <div class="mi"><x-icono n="check-bare" /></div>
            <div>
                <h3>Confirmar venta</h3>
                <p>Revisa los datos antes de registrar la venta.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('ventas.guardar') }}" id="form-venta">
            @csrf
            <div class="modal-body">
                <div class="form-grid" style="margin-bottom:16px;">
                    <div class="field" id="campo-cliente-libre">
                        <label>Cliente (opcional)</label>
                        <input type="text" name="cliente" placeholder="Público general">
                    </div>
                    <div class="field">
                        <label>Método de pago</label>
                        <select name="metodo_pago" id="metodo_pago" onchange="alCambiarMetodoPago(this.value)">
                            <option value="Efectivo">Efectivo</option>
                            <option value="Tarjeta">Tarjeta</option>
                            <option value="Transferencia">Transferencia</option>
                            <option value="Saldo">Saldo de cliente</option>
                        </select>
                    </div>
                </div>

                <div id="panel-saldo" style="display:none;margin-bottom:16px;">
                    <div class="field">
                        <label>Buscar cliente</label>
                        <input type="text" id="buscar-cliente" placeholder="Escribe el nombre del cliente…" autocomplete="off" oninput="buscarClientes(this.value)">
                    </div>
                    <div id="resultados-cliente" style="border:1px solid var(--borde);border-radius:var(--radius-sm);margin-top:4px;display:none;max-height:160px;overflow-y:auto;"></div>

                    <div id="cliente-elegido" style="display:none;margin-top:10px;padding:10px 12px;background:var(--azul-tinte);border:1px solid var(--azul);border-radius:var(--radius-sm);font-size:13px;">
                        <b id="ce-nombre"></b> · disponible: <b id="ce-disponible"></b>
                        <button type="button" class="btn btn-ghost" style="padding:2px 8px;margin-left:8px;font-size:11px;" onclick="quitarClienteElegido()">Cambiar</button>
                    </div>

                    <div id="alerta-credito" class="alert alert-error" style="display:none;margin-top:10px;margin-bottom:0;"><x-icono n="alerta" /><span></span></div>

                    <button type="button" id="btn-cliente-nuevo" class="btn btn-ghost" style="margin-top:10px;font-size:11.5px;" onclick="mostrarClienteNuevo()">+ Registrar cliente nuevo</button>

                    <div id="form-cliente-nuevo" class="form-grid" style="display:none;margin-top:12px;">
                        <div class="field full">
                            <label>Nombre del nuevo cliente</label>
                            <input type="text" id="cn-nombre" placeholder="Nombre completo">
                        </div>
                        <div class="field">
                            <label>Teléfono (opcional)</label>
                            <input type="text" id="cn-telefono">
                        </div>
                        <div class="field">
                            <label>Depósito que entrega ($)</label>
                            <input type="number" id="cn-deposito" step="0.01" min="0" placeholder="0.00">
                            <span class="hint">Se abona a su saldo. Debe cubrir al menos el total de esta venta.</span>
                        </div>
                    </div>
                </div>

                <div class="modal-summary">
                    <div class="line"><span id="m-conteo">0 artículos</span><span id="m-subtotal">$0.00</span></div>
                    <div class="line"><span>IVA (16%)</span><span id="m-impuesto">$0.00</span></div>
                    <div class="line total"><span>Total a pagar</span><span id="m-total">$0.00</span></div>
                </div>
                <div id="articulos-ocultos"></div>
                <input type="hidden" name="cliente_id" id="campo-cliente-id">
                <input type="hidden" name="cliente_nuevo_nombre" id="campo-cliente-nuevo-nombre">
                <input type="hidden" name="cliente_nuevo_telefono" id="campo-cliente-nuevo-telefono">
                <input type="hidden" name="cliente_nuevo_deposito" id="campo-cliente-nuevo-deposito">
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

    // Escapa texto antes de insertarlo con innerHTML (los nombres de cliente los elige el propio cliente).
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
            caja.innerHTML = '<div class="cart-empty">Toca un producto para agregarlo a la venta.</div>';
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
        document.getElementById('btn-cobrar').disabled = items.length === 0;
    }

    function abrirModal() {
        const t = totales();
        if (t.conteo === 0) return;
        document.getElementById('m-conteo').textContent = t.conteo + (t.conteo === 1 ? ' artículo' : ' artículos');
        document.getElementById('m-subtotal').textContent = fmt(t.subtotal);
        document.getElementById('m-impuesto').textContent = fmt(t.impuesto);
        document.getElementById('m-total').textContent = fmt(t.total);
        verificarSaldo();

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

    // ---------- Pago con saldo de cliente ----------
    let clienteElegido = null; // {id, nombre, saldo}
    let timerBusqueda = null;

    function alCambiarMetodoPago(valor) {
        const panel = document.getElementById('panel-saldo');
        const campoLibre = document.getElementById('campo-cliente-libre');
        const esSaldo = valor === 'Saldo';
        panel.style.display = esSaldo ? 'block' : 'none';
        campoLibre.style.display = esSaldo ? 'none' : 'block';
        if (!esSaldo) {
            quitarClienteElegido();
            ocultarClienteNuevo();
            document.getElementById('alerta-credito').style.display = 'none';
        }
        verificarSaldo();
    }

    function buscarClientes(texto) {
        clearTimeout(timerBusqueda);
        const caja = document.getElementById('resultados-cliente');
        if (texto.trim().length === 0) { caja.style.display = 'none'; caja.innerHTML = ''; return; }
        timerBusqueda = setTimeout(() => {
            fetch("{{ route('clientes.buscar') }}?q=" + encodeURIComponent(texto))
                .then(r => r.json())
                .then(lista => {
                    if (lista.length === 0) {
                        caja.innerHTML = '<div style="padding:10px 12px;font-size:13px;color:var(--texto-suave);">Sin resultados</div>';
                    } else {
                        caja.innerHTML = lista.map(c => `
                            <div style="padding:9px 12px;font-size:13px;cursor:pointer;border-bottom:1px solid var(--superficie-2);"
                                 onmouseover="this.style.background='var(--superficie-2)'" onmouseout="this.style.background=''"
                                 onclick='seleccionarCliente(${c.id}, ${JSON.stringify(c.nombre)}, ${c.saldo})'>
                                <b>${escapeHtml(c.nombre)}</b> — saldo: ${fmt(c.saldo)}
                            </div>`).join('');
                    }
                    caja.style.display = 'block';
                });
        }, 250);
    }

    function seleccionarCliente(id, nombre, saldo) {
        clienteElegido = {id, nombre, saldo};
        document.getElementById('campo-cliente-id').value = id;
        document.getElementById('ce-nombre').textContent = nombre;
        document.getElementById('ce-disponible').textContent = fmt(saldo);
        document.getElementById('cliente-elegido').style.display = 'block';
        document.getElementById('buscar-cliente').value = '';
        document.getElementById('resultados-cliente').style.display = 'none';
        ocultarClienteNuevo();
        verificarSaldo();
    }

    function quitarClienteElegido() {
        clienteElegido = null;
        document.getElementById('campo-cliente-id').value = '';
        document.getElementById('cliente-elegido').style.display = 'none';
        verificarSaldo();
    }

    function mostrarClienteNuevo() {
        document.getElementById('form-cliente-nuevo').style.display = 'grid';
        document.getElementById('btn-cliente-nuevo').style.display = 'none';
        quitarClienteElegido();
    }

    function ocultarClienteNuevo() {
        document.getElementById('form-cliente-nuevo').style.display = 'none';
        document.getElementById('btn-cliente-nuevo').style.display = 'inline-flex';
        document.getElementById('cn-nombre').value = '';
        document.getElementById('cn-telefono').value = '';
        document.getElementById('cn-deposito').value = '';
    }

    function verificarSaldo() {
        const aviso = document.getElementById('alerta-credito');
        if (document.getElementById('metodo_pago').value !== 'Saldo' || !clienteElegido) {
            aviso.style.display = 'none';
            return;
        }
        const t = totales();
        if (clienteElegido.saldo < t.total) {
            aviso.querySelector('span').textContent = `Saldo insuficiente: disponible ${fmt(clienteElegido.saldo)}, total ${fmt(t.total)}.`;
            aviso.style.display = 'flex';
        } else {
            aviso.style.display = 'none';
        }
    }

    document.getElementById('form-venta').addEventListener('submit', function (e) {
        const metodo = document.getElementById('metodo_pago').value;
        if (metodo !== 'Saldo') return;

        const nombreNuevo = document.getElementById('cn-nombre').value.trim();
        if (!clienteElegido && !nombreNuevo) {
            e.preventDefault();
            alert('Elige un cliente existente o registra uno nuevo para pagar con saldo.');
            return;
        }
        if (nombreNuevo) {
            const deposito = parseFloat(document.getElementById('cn-deposito').value) || 0;
            const t = totales();
            if (deposito < t.total) {
                e.preventDefault();
                alert(`El depósito (${fmt(deposito)}) debe cubrir al menos el total de la venta (${fmt(t.total)}).`);
                return;
            }
            document.getElementById('campo-cliente-nuevo-nombre').value = nombreNuevo;
            document.getElementById('campo-cliente-nuevo-telefono').value = document.getElementById('cn-telefono').value.trim();
            document.getElementById('campo-cliente-nuevo-deposito').value = deposito;
        }
        if (clienteElegido) {
            verificarSaldo();
            const t = totales();
            if (clienteElegido.saldo < t.total) {
                e.preventDefault();
                alert('Este cliente no tiene saldo suficiente para esta venta.');
            }
        }
    });
</script>
@endpush
