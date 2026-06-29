<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /** Consulta de productos (con buscador). */
    public function index(Request $request)
    {
        $search = trim((string) $request->get('q'));

        $products = Product::with('category')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('products.index', compact('products', 'search'));
    }

    /** Formulario para agregar producto. */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    /** Guarda un nuevo producto (actualiza automáticamente la tabla). */
    public function store(Request $request)
    {
        $data = $this->validateProduct($request);
        $data['image'] = $this->storeImage($request);

        Product::create($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Producto registrado correctamente. La tabla se actualizó.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request, $product->id);

        if ($request->hasFile('image')) {
            $this->deleteImage($product->image);
            $data['image'] = $this->storeImage($request);
        }

        $product->update($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product)
    {
        $this->deleteImage($product->image);
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Producto eliminado.');
    }

    private function validateProduct(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'code'        => ['required', 'string', 'max:50', 'unique:products,code' . ($id ? ",{$id}" : '')],
            'name'        => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'numeric', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'code.required'  => 'El código es obligatorio.',
            'code.unique'    => 'Ya existe un producto con ese código.',
            'name.required'  => 'El nombre es obligatorio.',
            'price.required' => 'El precio es obligatorio.',
            'price.numeric'  => 'El precio debe ser un número.',
            'stock.required' => 'El stock es obligatorio.',
            'image.image'    => 'El archivo debe ser una imagen.',
            'image.max'      => 'La imagen no debe superar 4 MB.',
        ]);
    }

    /** Guarda la imagen en public/uploads/products (sin symlink, compatible con Hostinger). */
    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');
        $dir  = public_path('uploads/products');

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = uniqid('prod_') . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/products/' . $filename;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
