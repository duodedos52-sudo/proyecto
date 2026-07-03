<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AutenticacionController extends Controller
{
    public function mostrarIngreso()
    {
        return view('ingreso');
    }

    public function ingresar(Request $solicitud)
    {
        $credenciales = $solicitud->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'El correo es obligatorio.',
            'email.email'       => 'Ingresa un correo válido.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        if (! Auth::attempt($credenciales, $solicitud->boolean('recordar'))) {
            return back()
                ->withInput($solicitud->only('email'))
                ->withErrors(['email' => 'Las credenciales no coinciden con nuestros registros.']);
        }

        $usuario = Auth::user();

        if ($usuario->esCliente() && ! $usuario->correoVerificado()) {
            Auth::logout();
            $solicitud->session()->put('verificacion_id', $usuario->id);
            return redirect()->route('verificar-correo')
                ->with('error', 'Primero debes verificar tu correo. Te reenviamos un código si lo necesitas.');
        }

        $solicitud->session()->regenerate();

        $destino = $usuario->esCliente() ? route('clientes-portal.panel') : route('panel');

        return redirect()->intended($destino);
    }

    public function salir(Request $solicitud)
    {
        Auth::logout();
        $solicitud->session()->invalidate();
        $solicitud->session()->regenerateToken();

        return redirect()->route('login');
    }
}
