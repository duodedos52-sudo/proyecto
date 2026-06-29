<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /** Pantalla de punto de venta. */
    public function create(Request $request)
    {
        $search = trim((string) $request->get('q'));

        $products = Product::where('active', true)
            ->where('stock', '>', 0)
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->get();

        return view('sales.create', compact('products', 'search'));
    }

    /** Historial de ventas. */
    public function index()
    {
        $sales = Sale::with('user')->latest()->paginate(12);
        return view('sales.index', compact('sales'));
    }

    /** Detalle / ticket de una venta. */
    public function show(Sale $sale)
    {
        $sale->load('items', 'user');
        return view('sales.show', compact('sale'));
    }

    /** Registra la venta (confirmada desde el ModalView). */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer'       => ['nullable', 'string', 'max:150'],
            'payment_method' => ['required', 'string', 'in:Efectivo,Tarjeta,Transferencia'],
            'items'          => ['required', 'array', 'min:1'],
            'items.*.id'     => ['required', 'exists:products,id'],
            'items.*.qty'    => ['required', 'integer', 'min:1'],
        ], [
            'items.required' => 'Agrega al menos un producto a la venta.',
        ]);

        try {
            $sale = DB::transaction(function () use ($data) {
                $subtotal = 0;
                $lines    = [];

                foreach ($data['items'] as $item) {
                    /** @var Product $product */
                    $product = Product::lockForUpdate()->findOrFail($item['id']);

                    if ($product->stock < $item['qty']) {
                        throw new \RuntimeException("Stock insuficiente para «{$product->name}». Disponible: {$product->stock}.");
                    }

                    $lineTotal = $product->price * $item['qty'];
                    $subtotal += $lineTotal;

                    $lines[] = [
                        'product'    => $product,
                        'quantity'   => $item['qty'],
                        'unit_price' => $product->price,
                        'subtotal'   => $lineTotal,
                    ];
                }

                $tax   = round($subtotal * 0.16, 2); // IVA 16%
                $total = $subtotal + $tax;

                $sale = Sale::create([
                    'folio'          => 'V-' . str_pad((string) (Sale::max('id') + 1), 6, '0', STR_PAD_LEFT),
                    'user_id'        => Auth::id(),
                    'customer'       => $data['customer'] ?? null,
                    'subtotal'       => $subtotal,
                    'tax'            => $tax,
                    'total'          => $total,
                    'payment_method' => $data['payment_method'],
                ]);

                foreach ($lines as $line) {
                    SaleItem::create([
                        'sale_id'      => $sale->id,
                        'product_id'   => $line['product']->id,
                        'product_name' => $line['product']->name,
                        'quantity'     => $line['quantity'],
                        'unit_price'   => $line['unit_price'],
                        'subtotal'     => $line['subtotal'],
                    ]);

                    // Descuenta stock automáticamente
                    $line['product']->decrement('stock', $line['quantity']);
                }

                return $sale;
            });
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', "Venta {$sale->folio} registrada correctamente.");
    }
}
