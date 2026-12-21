<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión.
     */
    public function showForm()
    {
        return view('auth.login');
    }

    /**
     * Procesa el inicio de sesión.
     */
    public function processForm(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Ingresá tu correo electrónico.',
            'email.email' => 'El correo no tiene un formato válido.',
            'password.required' => 'Ingresá tu contraseña.',
        ]);

        if (!Auth::attempt($credentials)) {
            return redirect()
                ->route('auth.login.form')
                ->with('feedback.message', 'El correo o la contraseña no son correctos.')
                ->with('feedback.type', 'danger')
                ->withInput();
        }

        $request->session()->regenerate();

        $home = Auth::user()->role === 'admin' ? 'admin.home' : 'index';

        return redirect()
            ->intended(route($home))
            ->with('feedback.message', '¡Hola de nuevo, ' . Auth::user()->name . '!')
            ->with('feedback.type', 'success');
    }

    /**
     * Cierra la sesión.
     */
    public function processLogout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('index')
            ->with('feedback.message', 'Cerraste la sesión. ¡Hasta luego!')
            ->with('feedback.type', 'success');
    }
}
