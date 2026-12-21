<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use MercadoPago\Client\Payment\PaymentClient;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\MercadoPagoConfig;
use MercadoPago\Net\MPSearchRequest;

/**
 * Conexión con Mercado Pago (Checkout Pro).
 */
class MercadoPagoService
{
    public function __construct()
    {
        MercadoPagoConfig::setAccessToken((string) config('services.mercadopago.access_token'));
        MercadoPagoConfig::setRuntimeEnviroment(MercadoPagoConfig::LOCAL);
        MercadoPagoConfig::setConnectionTimeout(5000);
        MercadoPagoConfig::setMaxRetries(1);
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
            'external_reference' => $order->payment_reference,
            // Mercado Pago solo muestra "Volver al sitio" si estas URLs son https.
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
     * Busca los pagos de una compra y devuelve el aprobado o, si no hay
     * ninguno, el más reciente. Devuelve null si todavía no se intentó pagar.
     *
     * @return array{id: string, status: string}|null
     *
     * @throws \MercadoPago\Exceptions\MPApiException
     */
    public function findPayment(Order $order): ?array
    {
        if ($order->payment_reference === null) {
            return null;
        }

        $search = (new PaymentClient())->search(new MPSearchRequest(30, 0, [
            'external_reference' => $order->payment_reference,
            'sort' => 'date_created',
            'criteria' => 'desc',
        ]));

        $payments = collect($search->results)
            ->filter(fn ($payment) => $payment->external_reference === $order->payment_reference);

        $payment = $payments->firstWhere('status', 'approved') ?? $payments->first();

        return $payment === null
            ? null
            : ['id' => (string) $payment->id, 'status' => $payment->status];
    }
}
