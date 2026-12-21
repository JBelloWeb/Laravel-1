<x-layouts.main>
    <x-slot:title>Compra #{{ $order->order_id }}</x-slot:title>

    <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-arcilla hover-linea">← Volver a mis compras</a>

    <article class="mt-4">
        <header class="flex flex-wrap items-center gap-3">
            <h1 class="font-display text-3xl font-bold">Compra #{{ $order->order_id }}</h1>
            <x-order-status :status="$order->status" />
        </header>

        <dl class="mt-6 grid max-w-xl grid-cols-[auto_1fr] gap-x-6 gap-y-2 text-sm">
            <dt class="font-semibold">Fecha del pedido</dt>
            <dd>
                <time datetime="{{ $order->created_at?->format('Y-m-d\TH:i') }}">
                    {{ $order->created_at?->format('d/m/Y H:i') }}
                </time>
            </dd>

            <dt class="font-semibold">Pagada el</dt>
            <dd>
                @if ($order->paid_at)
                    <time datetime="{{ $order->paid_at->format('Y-m-d\TH:i') }}">{{ $order->paid_at->format('d/m/Y H:i') }}</time>
                @else
                    —
                @endif
            </dd>

            @if ($order->payment_id)
                <dt class="font-semibold">Pago en Mercado Pago</dt>
                <dd>#{{ $order->payment_id }}</dd>
            @endif
        </dl>

        <section aria-labelledby="libros-titulo" class="mt-8 border border-tinta/20 bg-white">
            <h2 id="libros-titulo" class="border-b border-tinta/10 bg-papel-hondo px-4 py-3 font-semibold">Libros</h2>
            <x-order-items :order="$order" />
        </section>

        @if ($order->isPending())
            <form action="{{ route('checkout.pay', ['id' => $order->order_id]) }}" method="post" class="mt-6">
                @csrf
                <button type="submit" class="btn-solido px-6 py-3">Pagar con Mercado Pago</button>
                <p class="mt-2 text-sm text-tinta-suave">¿Ya la pagaste? Volvé a esta página después de pagar y se actualiza el estado.</p>
            </form>
        @endif
    </article>
</x-layouts.main>
