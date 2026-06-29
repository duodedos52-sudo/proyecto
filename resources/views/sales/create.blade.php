@extends('layouts.app')

@section('title', 'Punto de venta')
@section('subtitle', 'Selecciona productos y confirma la venta')

@section('content')
<div class="pos">
    {{-- Catálogo --}}
    <div>
        <form method="GET" action="{{ route('sales.create') }}" class="pos-search flex gap">
            <input type="text" name="q" value="{{ $search }}" placeholder="Buscar producto por nombre o código…"
                   style="flex:1;padding:11px 14px;border:1px solid var(--line-strong);border-radius:12px;font-size:15px;font-family:inherit;">
            <button class="btn btn-primary" type="submit">Buscar</button>
        </form>

        @if ($products->isEmpty())
            <div class="card empty-state"><div class="e-ic">📦</div>No hay productos disponibles con stock.</div>
        @else
            <div class="pos-grid">
                @foreach ($products as $product)
                    <button type="button" class="prod-card"
                            onclick='addToCart(@json($product->id), @json($product->name), @json($product->code), {{ $product->price }}, {{ $product->stock }})'>
                        <img class="img" src="{{ $product->image_url }}" alt="">
                        <div class="body">
                            <div class="name">{{ $product->name }}</div>
                            <div class="meta">
                                <span class="price">${{ number_format($product->price, 2) }}</span>
                                <span class="stock">{{ $product->stock }} uds</span>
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
        <div class="cart-items" id="cart-items">
            <div class="cart-empty" id="cart-empty">Toca un producto para agregarlo a la venta.</div>
        </div>
        <div class="cart-foot">
            <div class="line"><span>Subtotal</span><span id="f-subtotal">$0.00</span></div>
            <div class="line"><span>IVA (16%)</span><span id="f-tax">$0.00</span></div>
            <div class="total"><span>Total</span><span id="f-total">$0.00</span></div>
            <button class="btn btn-primary btn-block btn-lg" id="btn-checkout" onclick="openModal()" disabled>
                Cobrar
            </button>
        </div>
    </div>
</div>

{{-- ModalView de confirmación --}}
<div class="modal-overlay" id="modal">
    <div class="modal">
        <div class="modal-head">
            <div class="mi">✓</div>
            <h3>Confirmar venta</h3>
            <p>Revisa los datos antes de registrar la venta.</p>
        </div>
        <form method="POST" action="{{ route('sales.store') }}" id="sale-form">
            @csrf
            <div class="modal-body">
                <div class="form-grid" style="margin-bottom:16px;">
                    <div class="field">
                        <label>Cliente (opcional)</label>
                        <input type="text" name="customer" placeholder="Público general">
                    </div>
                    <div class="field">
                        <label>Método de pago</label>
                        <select name="payment_method">
                            <option value="Efectivo">Efectivo</option>
                            <option value="Tarjeta">Tarjeta</option>
                            <option value="Transferencia">Transferencia</option>
                        </select>
                    </div>
                </div>
                <div class="modal-summary">
                    <div class="line"><span id="m-count">0 artículos</span><span id="m-subtotal">$0.00</span></div>
                    <div class="line"><span>IVA (16%)</span><span id="m-tax">$0.00</span></div>
                    <div class="line total"><span>Total a pagar</span><span id="m-total">$0.00</span></div>
                </div>
                <div id="hidden-items"></div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" onclick="closeModal()">Cancelar</button>
                <button type="submit" class="btn btn-primary">Confirmar venta</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const TAX_RATE = 0.16;
    let cart = {}; // id -> {id, name, code, price, stock, qty}

    const fmt = n => '$' + n.toLocaleString('es-MX', {minimumFractionDigits: 2, maximumFractionDigits: 2});

    function addToCart(id, name, code, price, stock) {
        if (cart[id]) {
            if (cart[id].qty < stock) cart[id].qty++;
        } else {
            cart[id] = {id, name, code, price, stock, qty: 1};
        }
        render();
    }

    function changeQty(id, delta) {
        if (!cart[id]) return;
        cart[id].qty += delta;
        if (cart[id].qty <= 0) delete cart[id];
        else if (cart[id].qty > cart[id].stock) cart[id].qty = cart[id].stock;
        render();
    }

    function totals() {
        let subtotal = 0, count = 0;
        Object.values(cart).forEach(i => { subtotal += i.price * i.qty; count += i.qty; });
        const tax = Math.round(subtotal * TAX_RATE * 100) / 100;
        return {subtotal, tax, total: subtotal + tax, count};
    }

    function render() {
        const box = document.getElementById('cart-items');
        const items = Object.values(cart);
        if (items.length === 0) {
            box.innerHTML = '<div class="cart-empty">Toca un producto para agregarlo a la venta.</div>';
        } else {
            box.innerHTML = items.map(i => `
                <div class="cart-row">
                    <div class="ci-name">${i.name}<small>${fmt(i.price)} c/u</small></div>
                    <div class="qty">
                        <button type="button" onclick="changeQty(${i.id}, -1)">−</button>
                        <span>${i.qty}</span>
                        <button type="button" onclick="changeQty(${i.id}, 1)">+</button>
                    </div>
                    <div class="ci-sub">${fmt(i.price * i.qty)}</div>
                </div>`).join('');
        }
        const t = totals();
        document.getElementById('f-subtotal').textContent = fmt(t.subtotal);
        document.getElementById('f-tax').textContent = fmt(t.tax);
        document.getElementById('f-total').textContent = fmt(t.total);
        document.getElementById('btn-checkout').disabled = items.length === 0;
    }

    function openModal() {
        const t = totals();
        if (t.count === 0) return;
        document.getElementById('m-count').textContent = t.count + (t.count === 1 ? ' artículo' : ' artículos');
        document.getElementById('m-subtotal').textContent = fmt(t.subtotal);
        document.getElementById('m-tax').textContent = fmt(t.tax);
        document.getElementById('m-total').textContent = fmt(t.total);

        const hidden = document.getElementById('hidden-items');
        hidden.innerHTML = Object.values(cart).map((i, idx) => `
            <input type="hidden" name="items[${idx}][id]" value="${i.id}">
            <input type="hidden" name="items[${idx}][qty]" value="${i.qty}">`).join('');

        document.getElementById('modal').classList.add('open');
    }

    function closeModal() { document.getElementById('modal').classList.remove('open'); }

    document.getElementById('modal').addEventListener('click', e => {
        if (e.target.id === 'modal') closeModal();
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>
@endpush
