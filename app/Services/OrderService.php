<?php

namespace App\Services;

use App\Models\Book;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Alta de compras y cambios de estado según el pago.
 */
class OrderService
{
    public function __construct(private MercadoPagoService $mercadoPago)
    {
    }

    /**
     * Crea una compra pendiente con los libros del carrito,
     * guardando el precio que tiene cada libro en este momento.
     *
     * @param  Collection<int, CartItem>  $cartItems  con la relación book cargada
     */
    public function createFromCart(User $user, Collection $cartItems): Order
    {
        return DB::transaction(function () use ($user, $cartItems) {
            $order = $user->orders()->create([
                'status' => Order::STATUS_PENDING,
                'total' => $cartItems->sum(fn (CartItem $item) => $item->subtotal()),
                'payment_reference' => (string) Str::uuid(),
            ]);

            foreach ($cartItems as $cartItem) {
                $order->items()->create([
                    'book_id' => $cartItem->book_id,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $cartItem->book->price,
                ]);
            }

            return $order;
        });
    }

    /**
     * Actualiza las últimas compras sin pagar del usuario. Las rechazadas
     * se miran solo el primer día, por si reintentó con otra tarjeta.
     */
    public function syncUserPayments(User $user): void
    {
        $orders = $user->orders()
            ->whereNotNull('payment_reference')
            ->where(fn ($query) => $query
                ->where('status', Order::STATUS_PENDING)
                ->orWhere(fn ($query) => $query
                    ->where('status', Order::STATUS_REJECTED)
                    ->where('created_at', '>=', now()->subDay())))
            ->latest('order_id')
            ->take(3)
            ->get();

        foreach ($orders as $order) {
            if (! $this->syncPayment($order)) {
                break;
            }
        }
    }

    /**
     * Le pregunta a Mercado Pago por el pago de la compra y lo aplica.
     * Devuelve false si no se pudo consultar.
     */
    public function syncPayment(Order $order): bool
    {
        if (! $order->canBePaid()) {
            return true;
        }

        try {
            $payment = $this->mercadoPago->findPayment($order);
        } catch (\Throwable $th) {
            report($th);

            return false;
        }

        if ($payment !== null) {
            $this->applyPaymentStatus($order, $payment['id'], $payment['status']);
        }

        return true;
    }

    /**
     * Aplica a la compra el estado del pago informado por Mercado Pago.
     * Una compra ya cobrada no se vuelve a procesar, y una rechazada
     * solo cambia si después se aprobó otro pago.
     */
    public function applyPaymentStatus(Order $order, string $paymentId, string $paymentStatus): void
    {
        if ($paymentStatus === 'approved') {
            $this->markAsPaid($order, $paymentId);
        } elseif (! $order->isPending()) {
            return;
        } elseif (in_array($paymentStatus, ['rejected', 'cancelled'], true)) {
            $order->update([
                'status' => Order::STATUS_REJECTED,
                'payment_id' => $paymentId,
            ]);
        } else {
            $order->update(['payment_id' => $paymentId]);
        }
    }

    /**
     * Marca la compra como pagada, descuenta el stock y saca esos
     * libros del carrito del usuario.
     */
    private function markAsPaid(Order $order, string $paymentId): void
    {
        DB::transaction(function () use ($order, $paymentId) {
            // Se bloquea la fila para no descontar el stock dos veces
            // si la compra se consulta desde dos pestañas a la vez.
            $order->setRawAttributes(
                Order::whereKey($order->order_id)->lockForUpdate()->firstOrFail()->getAttributes(),
                true
            );

            if (! $order->canBePaid()) {
                return;
            }

            $order->update([
                'status' => Order::STATUS_PAID,
                'paid_at' => now(),
                'payment_id' => $paymentId,
            ]);

            $order->loadMissing('items');

            foreach ($order->items as $item) {
                Book::whereKey($item->book_id)
                    ->where('stock', '>=', $item->quantity)
                    ->decrement('stock', $item->quantity);
            }

            $order->user->cartItems()
                ->whereIn('book_id', $order->items->pluck('book_id'))
                ->delete();
        });
    }
}
