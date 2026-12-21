<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use MercadoPago\Client\Payment\PaymentClient;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\MercadoPagoConfig;

/**
 * Conexión con Mercado Pago (Checkout Pro).
 */
class MercadoPagoService
{
    public function __construct()
    {
        MercadoPagoConfig::setAccessToken((string) config('services.mercadopago.access_token'));
        MercadoPagoConfig::setRuntimeEnviroment(MercadoPagoConfig::LOCAL);
    }

    /**
     * Crea la preferencia de pago de una compra.
     *
     * @return array{id: string, url: string}
     *
     * @throws \MercadoPago\Exceptions\MPApiException
     */
    public function createPreference(Order $order): array
    {
        $order->loadMissing('items.book');

        $preference = (new PreferenceClient())->create([
            'items' => $order->items->map(fn (OrderItem $item) => [
                'id' => (string) $item->book_id,
                'title' => $item->book->title,
                'quantity' => $item->quantity,
                'unit_price' => (float) $item->unit_price,
                'currency_id' => 'ARS',
            ])->values()->all(),
            'external_reference' => (string) $order->order_id,
            'back_urls' => [
                'success' => route('checkout.result', ['result' => 'exito']),
                'pending' => route('checkout.result', ['result' => 'pendiente']),
                'failure' => route('checkout.result', ['result' => 'error']),
            ],
            'statement_descriptor' => 'LIBRERIA SEMPERE',
        ]);

        return [
            'id' => $preference->id,
            'url' => config('services.mercadopago.sandbox')
                ? $preference->sandbox_init_point
                : $preference->init_point,
        ];
    }

    /**
     * Consulta un pago y devuelve su estado (approved, pending, rejected…).
     * Devuelve null si el pago no corresponde a la compra.
     *
     * @throws \MercadoPago\Exceptions\MPApiException
     */
    public function findPaymentStatus(string $paymentId, Order $order): ?string
    {
        $payment = (new PaymentClient())->get((int) $paymentId);

        if ((string) $payment->external_reference !== (string) $order->order_id) {
            return null;
        }

        return $payment->status;
    }
}
