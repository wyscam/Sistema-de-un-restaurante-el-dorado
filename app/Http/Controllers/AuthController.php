<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectUserByRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'El correo institucional es obligatorio.',
            'email.email' => 'Ingrese un correo electrónico válido.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            return $this->redirectUserByRole($user)
                ->with('success', "¡Bienvenido(a) {$user->name}! Ha iniciado sesión como {$user->rol->nombre}.");
        }

        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'Ha cerrado sesión correctamente.');
    }

    protected function redirectUserByRole($user)
    {
        if ($user->esAdmin()) {
            return redirect()->route('dashboard');
        } elseif ($user->esCajero()) {
            return redirect()->route('ventas.index');
        } elseif ($user->esMozo()) {
            return redirect()->route('pedidos.index');
        } elseif ($user->esCocina()) {
            return redirect()->route('cocina.index');
        } elseif ($user->esLimpieza()) {
            return redirect()->route('limpieza.index');
        }

        return redirect()->route('dashboard');
    }
}
