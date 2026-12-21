<x-layouts.main>
    <x-slot:title>Mis compras</x-slot:title>

    <a href="{{ route('profile.show') }}" class="text-sm font-semibold text-arcilla hover-linea">← Volver a mi perfil</a>

    <header class="mt-4">
        <h1 class="font-display text-3xl font-bold">Mis compras</h1>
        <p class="mt-1 text-tinta-suave">Todas tus compras, de la más nueva a la más vieja.</p>
    </header>

    @if ($orders->isEmpty())
        <p class="mt-8 border border-dashed border-tinta/30 p-8 text-center text-tinta-suave">
            Todavía no hiciste compras.
        </p>
    @else
        <div class="relative mt-8 overflow-x-auto border border-tinta/20 bg-white">
            <table class="w-full text-left text-sm">
                <caption class="sr-only">Historial de compras</caption>
                <thead class="border-b border-tinta/10 bg-papel-hondo text-xs font-semibold uppercase tracking-wide text-tinta-suave">
                    <tr>
                        <th scope="col" class="px-4 py-3">Compra</th>
                        <th scope="col" class="px-4 py-3">Fecha</th>
                        <th scope="col" class="px-4 py-3">Libros</th>
                        <th scope="col" class="px-4 py-3">Estado</th>
                        <th scope="col" class="px-4 py-3 text-right">Total</th>
                        <th scope="col" class="px-4 py-3"><span class="sr-only">Acciones</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-tinta/10">
                    @foreach ($orders as $order)
                        <tr>
                            <th scope="row" class="px-4 py-3 font-semibold">#{{ $order->order_id }}</th>
                            <td class="px-4 py-3">
                                <time datetime="{{ $order->created_at?->format('Y-m-d') }}">
                                    {{ $order->created_at?->format('d/m/Y') }}
                                </time>
                            </td>
                            <td class="px-4 py-3">{{ $order->items_count }}</td>
                            <td class="px-4 py-3"><x-order-status :status="$order->status" /></td>
                            <td class="px-4 py-3 text-right">${{ number_format($order->total, 2, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('orders.show', ['id' => $order->order_id]) }}" class="font-semibold text-arcilla hover-linea">
                                    Ver detalle<span class="sr-only"> de la compra #{{ $order->order_id }}</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
</x-layouts.main>
