<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function indice()
    {
        $usuarios = Usuario::whereIn('rol', ['admin', 'empleado'])
            ->where('email', '!=', Usuario::EMAIL_AUTOSERVICIO)
            ->orderBy('nombre')
            ->paginate(12);
        return view('usuarios.lista', compact('usuarios'));
    }

    public function crear()
    {
        return view('usuarios.crear');
    }

    public function guardar(Request $solicitud)
    {
        $datos = $solicitud->validate([
            'nombre'      => ['required', 'string', 'max:150'],
            'email'       => ['required', 'email', 'max:150', 'unique:usuarios,email'],
            'rol'         => ['required', 'in:admin,empleado'],
            'contrasena'  => ['required', 'string', 'min:6'],
        ], [
            'nombre.required'     => 'El nombre es obligatorio.',
            'email.required'      => 'El correo es obligatorio.',
            'email.unique'        => 'Ya existe un usuario con ese correo.',
            'contrasena.required' => 'La contraseña es obligatoria.',
            'contrasena.min'      => 'La contraseña debe tener al menos 6 caracteres.',
        ]);

        Usuario::create([
            'nombre'     => $datos['nombre'],
            'email'      => $datos['email'],
            'rol'        => $datos['rol'],
            'contrasena' => Hash::make($datos['contrasena']),
        ]);

        return redirect()->route('usuarios.indice')->with('exito', 'Usuario creado correctamente.');
    }

    public function editar(Usuario $usuario)
    {
        abort_unless($usuario->esStaff(), 404);
        abort_if($usuario->esCuentaSistema(), 404);
        return view('usuarios.editar', compact('usuario'));
    }

    public function actualizar(Request $solicitud, Usuario $usuario)
    {
        abort_unless($usuario->esStaff(), 404);
        abort_if($usuario->esCuentaSistema(), 404);

        $datos = $solicitud->validate([
            'nombre'     => ['required', 'string', 'max:150'],
            'email'      => ['required', 'email', 'max:150', 'unique:usuarios,email,' . $usuario->id],
            'rol'        => ['required', 'in:admin,empleado'],
            'contrasena' => ['nullable', 'string', 'min:6'],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'email.required'  => 'El correo es obligatorio.',
            'email.unique'    => 'Ya existe un usuario con ese correo.',
            'contrasena.min'  => 'La contraseña debe tener al menos 6 caracteres.',
        ]);

        $usuario->nombre = $datos['nombre'];
        $usuario->email  = $datos['email'];
        $usuario->rol    = $datos['rol'];

        if (! empty($datos['contrasena'])) {
            $usuario->contrasena = Hash::make($datos['contrasena']);
        }

        $usuario->save();

        return redirect()->route('usuarios.indice')->with('exito', 'Usuario actualizado correctamente.');
    }

    public function eliminar(Usuario $usuario)
    {
        abort_unless($usuario->esStaff(), 404);
        abort_if($usuario->esCuentaSistema(), 404);

        if ($usuario->id === Auth::id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta mientras la usas.');
        }

        $usuario->delete();

        return redirect()->route('usuarios.indice')->with('exito', 'Usuario eliminado.');
    }
}
