<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Perfil del usuario: sus datos y un resumen de sus compras.
     */
    public function show(Request $request)
    {
        $user = $request->user();

        return view('profile.show', [
            'user' => $user,
            'ordersCount' => $user->orders()->count(),
            'totalSpent' => $user->orders()->whereIn('status', Order::PAID_STATUSES)->get()->sum('total'),
            'latestOrders' => $user->orders()->latest('order_id')->take(3)->get(),
        ]);
    }

    /**
     * Formularios para editar los datos y la contraseña.
     */
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Guarda el nombre y el email.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ], [
            'name.required' => 'Ingresá tu nombre.',
            'name.max' => 'El nombre no puede superar los :max caracteres.',
            'email.required' => 'Ingresá tu correo electrónico.',
            'email.email' => 'El correo no tiene un formato válido.',
            'email.max' => 'El correo no puede superar los :max caracteres.',
            'email.unique' => 'Ya hay otra cuenta con ese correo.',
        ]);

        $user->update($data);

        return redirect()
            ->route('profile.show')
            ->with('feedback.message', 'Actualizaste tus datos.')
            ->with('feedback.type', 'success');
    }

    /**
     * Cambia la contraseña después de confirmar la actual.
     */
    public function updatePassword(Request $request)
    {
        $request->validateWithBag('password', [
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed|different:current_password',
        ], [
            'current_password.required' => 'Ingresá tu contraseña actual.',
            'current_password.current_password' => 'La contraseña actual no es correcta.',
            'password.required' => 'Ingresá la contraseña nueva.',
            'password.min' => 'La contraseña nueva tiene que tener al menos :min caracteres.',
            'password.confirmed' => 'Las contraseñas nuevas no coinciden.',
            'password.different' => 'La contraseña nueva tiene que ser distinta de la actual.',
        ]);

        $request->user()->update(['password' => $request->input('password')]);
        $request->session()->regenerate();

        return redirect()
            ->route('profile.show')
            ->with('feedback.message', 'Cambiaste tu contraseña.')
            ->with('feedback.type', 'success');
    }
}
