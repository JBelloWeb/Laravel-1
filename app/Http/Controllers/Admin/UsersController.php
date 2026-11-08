<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UsersController extends Controller
{
    /**
     * Listado de usuarios con su cantidad de compras.
     */
    public function index()
    {
        return view('admin.users.index', [
            'users' => User::withCount('orders')->orderBy('name')->paginate(15),
        ]);
    }

    /**
     * Detalle de un usuario con sus compras.
     */
    public function show(int $id)
    {
        $user = User::with([
            'orders' => fn ($query) => $query->latest('paid_at'),
            'orders.items.book',
        ])->findOrFail($id);

        return view('admin.users.show', [
            'user' => $user,
            'totalSpent' => $user->orders->sum('total'),
        ]);
    }
}
