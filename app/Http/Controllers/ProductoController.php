<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /** Consulta de productos (con buscador, filtro por categoría y orden). */
    public function indice(Request $solicitud)
    {
        $busqueda    = trim((string) $solicitud->get('q'));
        $categoriaId = $solicitud->get('categoria_id');
        $orden       = $solicitud->get('orden', 'recientes');

        $productos = Producto::with('categoria')
            ->when($busqueda, function ($consulta) use ($busqueda) {
                $consulta->where(function ($q) use ($busqueda) {
                    $q->where('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('codigo', 'like', "%{$busqueda}%");
                });
            })
            ->when($categoriaId, function ($consulta) use ($categoriaId) {
                $consulta->where('categoria_id', $categoriaId);
            })
            ->when($orden === 'precio_asc',  fn ($c) => $c->orderBy('precio', 'asc'))
            ->when($orden === 'precio_desc', fn ($c) => $c->orderBy('precio', 'desc'))
            ->when($orden === 'nombre',      fn ($c) => $c->orderBy('nombre', 'asc'))
            ->when($orden === 'recientes',   fn ($c) => $c->latest())
            ->paginate(10)
            ->withQueryString();

        $categorias = Categoria::orderBy('nombre')->get();

        return view('productos.lista', compact('productos', 'busqueda', 'categoriaId', 'orden', 'categorias'));
    }

    /** Formulario para agregar producto. */
    public function crear()
    {
        $categorias = Categoria::orderBy('nombre')->get();
        return view('productos.crear', compact('categorias'));
    }

    /** Guarda un nuevo producto (actualiza automáticamente la tabla). */
    public function guardar(Request $solicitud)
    {
        $datos = $this->validarProducto($solicitud);
        $datos['imagen'] = $this->guardarImagen($solicitud);

        Producto::create($datos);

        return redirect()
            ->route('productos.indice')
            ->with('exito', 'Producto registrado correctamente. La tabla se actualizó.');
    }

    public function editar(Producto $producto)
    {
        $categorias = Categoria::orderBy('nombre')->get();
        return view('productos.editar', compact('producto', 'categorias'));
    }

    public function actualizar(Request $solicitud, Producto $producto)
    {
        $datos = $this->validarProducto($solicitud, $producto->id);

        if ($solicitud->hasFile('imagen')) {
            $this->eliminarImagen($producto->imagen);
            $datos['imagen'] = $this->guardarImagen($solicitud);
        }

        $producto->update($datos);

        return redirect()
            ->route('productos.indice')
            ->with('exito', 'Producto actualizado correctamente.');
    }

    public function eliminar(Producto $producto)
    {
        $this->eliminarImagen($producto->imagen);
        $producto->delete();

        return redirect()
            ->route('productos.indice')
            ->with('exito', 'Producto eliminado.');
    }

    private function validarProducto(Request $solicitud, ?int $id = null): array
    {
        return $solicitud->validate([
            'codigo'      => ['required', 'string', 'max:50', 'unique:productos,codigo' . ($id ? ",{$id}" : '')],
            'nombre'      => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string'],
            'precio'      => ['required', 'numeric', 'min:0'],
            'existencias' => ['required', 'integer', 'min:0'],
            'categoria_id' => ['nullable', 'exists:categorias,id'],
            'imagen'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'codigo.required'      => 'El código es obligatorio.',
            'codigo.unique'        => 'Ya existe un producto con ese código.',
            'nombre.required'      => 'El nombre es obligatorio.',
            'precio.required'      => 'El precio es obligatorio.',
            'precio.numeric'       => 'El precio debe ser un número.',
            'existencias.required' => 'Las existencias son obligatorias.',
            'imagen.image'         => 'El archivo debe ser una imagen.',
            'imagen.max'           => 'La imagen no debe superar 4 MB.',
        ]);
    }

    /** Guarda la imagen en public/uploads/products (sin symlink, compatible con Hostinger). */
    private function guardarImagen(Request $solicitud): ?string
    {
        if (! $solicitud->hasFile('imagen')) {
            return null;
        }

        $archivo = $solicitud->file('imagen');
        $carpeta = public_path('uploads/productos');

        if (! is_dir($carpeta)) {
            mkdir($carpeta, 0755, true);
        }

        // La extensión se toma del tipo MIME real del archivo (ya validado por la
        // regla "mimes"), no del nombre que envía el navegador, para no confiar
        // en un dato que el cliente podría falsificar.
        $extension = $archivo->extension() ?: $archivo->getClientOriginalExtension();
        $nombreArchivo = uniqid('prod_') . '.' . $extension;

        // No usamos $archivo->move() porque Symfony comprueba is_writable() antes de
        // escribir, y esa función reporta "false" en carpetas sincronizadas con OneDrive
        // aunque la escritura real funcione. copy() evita esa comprobación rota.
        copy($archivo->getRealPath(), $carpeta . DIRECTORY_SEPARATOR . $nombreArchivo);

        return 'uploads/productos/' . $nombreArchivo;
    }

    private function eliminarImagen(?string $ruta): void
    {
        if ($ruta && file_exists(public_path($ruta))) {
            @unlink(public_path($ruta));
        }
    }
}
