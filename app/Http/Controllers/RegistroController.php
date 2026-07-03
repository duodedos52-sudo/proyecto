<?php

namespace App\Http\Controllers;

use App\Mail\CodigoVerificacionMail;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

/**
 * Único punto de registro de la aplicación. Cualquiera que se registre aquí
 * obtiene una cuenta con rol "cliente" (saldo + tarjeta de crédito). Las
 * cuentas de personal (admin/empleado) las crea un administrador desde
 * /usuarios, no se autorregistran.
 */
class RegistroController extends Controller
{
    public function mostrarRegistro()
    {
        return view('registro');
    }

    public function registrar(Request $solicitud)
    {
        $datos = $solicitud->validate([
            'nombre'    => ['required', 'string', 'max:150'],
            'email'     => ['required', 'email', 'max:150', 'unique:usuarios,email'],
            'contrasena' => ['required', 'string', 'min:6'],
        ], [
            'nombre.required'     => 'El nombre es obligatorio.',
            'email.required'      => 'El correo es obligatorio.',
            'email.email'         => 'Ingresa un correo válido.',
            'email.unique'        => 'Ya existe una cuenta con ese correo.',
            'contrasena.required' => 'La contraseña es obligatoria.',
            'contrasena.min'      => 'La contraseña debe tener al menos 6 caracteres.',
        ]);

        $usuario = Usuario::create([
            'nombre'                 => $datos['nombre'],
            'email'                  => $datos['email'],
            'contrasena'             => Hash::make($datos['contrasena']),
            'rol'                    => 'cliente',
            'limite_credito'         => 0,
            'tarjeta_credito_activa' => false,
            'saldo'                  => 0,
        ]);

        $this->enviarCodigo($usuario);

        $solicitud->session()->put('verificacion_id', $usuario->id);

        return redirect()->route('verificar-correo');
    }

    public function mostrarVerificacion(Request $solicitud)
    {
        $usuarioId = $solicitud->session()->get('verificacion_id');
        if (! $usuarioId) {
            return redirect()->route('registro');
        }

        $usuario = Usuario::findOrFail($usuarioId);

        return view('verificar-correo', compact('usuario'));
    }

    public function verificar(Request $solicitud)
    {
        $usuarioId = $solicitud->session()->get('verificacion_id');
        if (! $usuarioId) {
            return redirect()->route('registro');
        }

        $datos = $solicitud->validate([
            'codigo' => ['required', 'string', 'size:6'],
        ], [
            'codigo.required' => 'Ingresa el código que enviamos a tu correo.',
            'codigo.size'     => 'El código debe tener 6 dígitos.',
        ]);

        $usuario = Usuario::findOrFail($usuarioId);

        if (! $usuario->codigoValido($datos['codigo'])) {
            return back()->withErrors(['codigo' => 'El código es incorrecto o ya expiró.']);
        }

        $usuario->forceFill([
            'email_verificado_en' => now(),
            'codigo_verificacion'  => null,
            'codigo_expira_en'     => null,
        ])->save();

        $solicitud->session()->forget('verificacion_id');
        Auth::login($usuario);
        $solicitud->session()->regenerate();

        $destino = $usuario->esCliente() ? route('clientes-portal.panel') : route('panel');

        return redirect($destino)->with('exito', 'Tu correo fue verificado. ¡Bienvenido!');
    }

    public function reenviarCodigo(Request $solicitud)
    {
        $usuarioId = $solicitud->session()->get('verificacion_id');
        if (! $usuarioId) {
            return redirect()->route('registro');
        }

        $usuario = Usuario::findOrFail($usuarioId);
        $this->enviarCodigo($usuario);

        return back()->with('exito', 'Te enviamos un nuevo código a tu correo.');
    }

    private function enviarCodigo(Usuario $usuario): void
    {
        $codigo = $usuario->generarCodigoVerificacion();

        // Se envía DESPUÉS de responder: el SMTP de Gmail tarda varios segundos
        // y no debe retrasar la redirección a la pantalla de verificación.
        dispatch(function () use ($usuario, $codigo) {
            try {
                Mail::to($usuario->email)->send(new CodigoVerificacionMail($usuario, $codigo));
            } catch (\Throwable $e) {
                // Si falla el envío, el cliente puede pedir "Reenviar código" en la pantalla siguiente.
            }
        })->afterResponse();
    }
}
