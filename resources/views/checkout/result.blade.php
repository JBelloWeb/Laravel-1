<x-layouts.main>
    <x-slot:title>Resultado del pago</x-slot:title>

    <article class="mx-auto max-w-3xl">
        <header>
            @if ($order->status === 'pagada')
                <h1 class="font-display text-3xl font-bold text-green-800">¡Gracias por tu compra!</h1>
                <p class="mt-2 text-tinta-suave">
                    Recibimos el pago de la compra #{{ $order->order_id }}. Te avisamos cuando la despachemos.
                </p>
            @elseif ($order->status === 'rechazada')
                <h1 class="font-display text-3xl font-bold text-red-800">El pago fue rechazado</h1>
                <p class="mt-2 text-tinta-suave">
                    Mercado Pago no aprobó el pago. Tus libros siguen en el carrito para que pruebes con otro medio.
                </p>
            @elseif ($result === 'error')
                <h1 class="font-display text-3xl font-bold">No se completó el pago</h1>
                <p class="mt-2 text-tinta-suave">
                    La compra #{{ $order->order_id }} quedó pendiente. Podés pagarla cuando quieras.
                </p>
            @else
                <h1 class="font-display text-3xl font-bold">Tu pago está en proceso</h1>
                <p class="mt-2 text-tinta-suave">
                    Mercado Pago todavía no confirmó el pago. Vas a ver el estado actualizado en tus compras.
                </p>
            @endif
        </header>

        <section aria-labelledby="detalle-titulo" class="mt-8 border border-tinta/20 bg-white">
            <header class="flex flex-wrap items-center justify-between gap-2 border-b border-tinta/10 bg-papel-hondo px-4 py-3">
                <h2 id="detalle-titulo" class="font-semibold">Compra #{{ $order->order_id }}</h2>
                <x-order-status :status="$order->status" />
            </header>
            <x-order-items :order="$order" />
        </section>

        <ul class="mt-6 flex flex-wrap gap-4 text-sm font-semibold">
            @if ($order->isPending())
                <li>
                    <form action="{{ route('checkout.pay', ['id' => $order->order_id]) }}" method="post">
                        @csrf
                        <button type="submit" class="btn-solido px-5 py-2">Pagar ahora</button>
                    </form>
                </li>
            @endif
            <li><a href="{{ route('orders.index') }}" class="btn-linea inline-block px-5 py-2">Ver mis compras</a></li>
            <li><a href="{{ route('books.index') }}" class="btn-linea inline-block px-5 py-2">Seguir comprando</a></li>
        </ul>
    </article>
</x-layouts.main>
