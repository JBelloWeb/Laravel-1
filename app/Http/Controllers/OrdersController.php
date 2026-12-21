<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrdersController extends Controller
{
    /**
     * Historial de compras del usuario.
     */
    public function index(Request $request)
    {
        return view('orders.index', [
            'orders' => $request->user()->orders()
                ->withCount('items')
                ->latest('order_id')
                ->paginate(10),
        ]);
    }

    /**
     * Detalle de una compra del usuario.
     */
    public function show(Request $request, int $id)
    {
        return view('orders.show', [
            'order' => $request->user()->orders()->with('items.book')->findOrFail($id),
        ]);
    }
}
