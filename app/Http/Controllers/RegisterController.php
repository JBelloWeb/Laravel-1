<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Muestra el formulario de registro.
     */
    public function showForm()
    {
        return view('auth.register');
    }

    /**
     * Crea la cuenta y deja al usuario con la sesión iniciada.
     */
    public function processForm(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Ingresá tu nombre.',
            'name.max' => 'El nombre no puede superar los :max caracteres.',
            'email.required' => 'Ingresá tu correo electrónico.',
            'email.email' => 'El correo no tiene un formato válido.',
            'email.unique' => 'Ya hay una cuenta con ese correo.',
            'password.required' => 'Ingresá una contraseña.',
            'password.min' => 'La contraseña tiene que tener al menos :min caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        // El rol no se toma del formulario.
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'cliente',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('index')
            ->with('feedback.message', 'Cuenta creada con éxito. ¡Hola, ' . $user->name . '!')
            ->with('feedback.type', 'success');
    }
}
