<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MercadoPagoService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(
        private OrderService $orderService,
        private MercadoPagoService $mercadoPago,
    ) {
    }

    /**
     * Crea la compra con el carrito y manda al usuario a pagar.
     */
    public function store(Request $request)
    {
        $user = $request->user();
        $items = $user->cartItems()->with('book')->get();

        if ($items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('feedback.message', 'Tu carrito está vacío.')
                ->with('feedback.type', 'danger');
        }

        $withoutStock = $items->first(fn ($item) => $item->quantity > $item->book->stock);

        if ($withoutStock !== null) {
            return redirect()
                ->route('cart.index')
                ->with('feedback.message', 'Solo quedan ' . $withoutStock->book->stock . ' unidades de ' . $withoutStock->book->title . '. Ajustá la cantidad.')
                ->with('feedback.type', 'danger');
        }

        $order = $this->orderService->createFromCart($user, $items);

        return $this->redirectToPayment($order);
    }

    /**
     * Vuelve a intentar el pago de una compra pendiente.
     */
    public function pay(Request $request, int $id)
    {
        $order = $request->user()->orders()
            ->where('status', Order::STATUS_PENDING)
            ->findOrFail($id);

        // Si ya la pagó, no se la vuelve a cobrar.
        $this->orderService->syncPayment($order);

        if (! $order->isPending()) {
            return redirect()->route('orders.show', ['id' => $order->order_id]);
        }

        return $this->redirectToPayment($order);
    }

    /**
     * Página a la que vuelve el usuario desde Mercado Pago.
     */
    public function result(Request $request, string $result)
    {
        $order = $request->user()->orders()
            ->where('payment_reference', (string) $request->query('external_reference'))
            ->firstOrFail();

        $this->orderService->syncPayment($order);

        return view('checkout.result', [
            'order' => $order->fresh('items.book'),
            'result' => $result,
        ]);
    }

    /**
     * Genera la preferencia y redirige al checkout de Mercado Pago.
     */
    private function redirectToPayment(Order $order)
    {
        if ($order->payment_reference === null) {
            $order->update(['payment_reference' => (string) Str::uuid()]);
        }

        try {
            $preference = $this->mercadoPago->createPreference($order);
        } catch (\Throwable $th) {
            report($th);

            return redirect()
                ->route('orders.show', ['id' => $order->order_id])
                ->with('feedback.message', 'No pudimos conectar con Mercado Pago. Tu compra quedó pendiente: probá pagarla de nuevo en unos minutos.')
                ->with('feedback.type', 'danger');
        }

        $order->update(['preference_id' => $preference['id']]);

        return redirect()->away($preference['url']);
    }
}
