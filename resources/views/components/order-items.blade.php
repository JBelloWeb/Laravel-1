@props(['order'])

<div {{ $attributes->class(['overflow-x-auto']) }}>
    <table class="w-full text-left text-sm">
        <caption class="sr-only">Libros de la compra #{{ $order->order_id }}</caption>
        <thead class="text-xs font-semibold uppercase tracking-wide text-tinta-suave">
            <tr>
                <th scope="col" class="px-4 py-2">Libro</th>
                <th scope="col" class="px-4 py-2 text-right">Cantidad</th>
                <th scope="col" class="px-4 py-2 text-right">Precio unitario</th>
                <th scope="col" class="px-4 py-2 text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-tinta/10">
            @foreach ($order->items as $item)
                <tr>
                    <th scope="row" class="px-4 py-2 font-normal">
                        <a href="{{ route('books.show', ['id' => $item->book_id]) }}" class="hover-linea">
                            {{ $item->book?->title ?? 'Libro no disponible' }}
                        </a>
                    </th>
                    <td class="px-4 py-2 text-right">{{ $item->quantity }}</td>
                    <td class="px-4 py-2 text-right">${{ number_format($item->unit_price, 2, ',', '.') }}</td>
                    <td class="px-4 py-2 text-right">${{ number_format($item->subtotal(), 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot class="border-t border-tinta/20 font-semibold">
            <tr>
                <th scope="row" colspan="3" class="px-4 py-2 text-right">Total</th>
                <td class="px-4 py-2 text-right">${{ number_format($order->total, 2, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</div>
