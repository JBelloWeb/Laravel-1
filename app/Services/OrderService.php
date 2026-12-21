<?php

namespace App\Services;

use App\Models\Book;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Alta de compras y cambios de estado según el pago.
 */
class OrderService
{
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
     * Aplica a la compra el estado del pago informado por Mercado Pago.
     * Una compra que ya no está pendiente no se vuelve a procesar.
     */
    public function applyPaymentStatus(Order $order, string $paymentId, string $paymentStatus): void
    {
        if (! $order->isPending()) {
            return;
        }

        if ($paymentStatus === 'approved') {
            $this->markAsPaid($order, $paymentId);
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
