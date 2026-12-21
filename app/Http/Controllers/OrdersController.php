<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    public function __construct(private OrderService $orderService)
    {
    }

    /**
     * Historial de compras del usuario.
     */
    public function index(Request $request)
    {
        $this->orderService->syncUserPayments($request->user());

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
        $order = $request->user()->orders()->with('items.book')->findOrFail($id);

        $this->orderService->syncPayment($order);

        return view('orders.show', [
            'order' => $order,
        ]);
    }
}
