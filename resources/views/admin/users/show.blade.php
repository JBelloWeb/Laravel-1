<x-layouts.admin>
    <x-slot:title>{{ $user->name }}</x-slot:title>

    <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-arcilla hover-linea">
        ← Volver a usuarios
    </a>

    <header class="mt-4">
        <h1 class="font-display text-3xl font-bold">{{ $user->name }}</h1>
        <p class="mt-1 text-tinta-suave">{{ $user->email }}</p>
    </header>

    <dl class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <div class="border-t-2 border-tinta pt-3">
            <dt class="text-sm font-semibold text-tinta-suave">Rol</dt>
            <dd class="mt-1 font-display text-xl font-bold">{{ $user->role === 'admin' ? 'Administrador' : 'Cliente' }}</dd>
        </div>
        <div class="border-t-2 border-tinta pt-3">
            <dt class="text-sm font-semibold text-tinta-suave">Cuenta creada</dt>
            <dd class="mt-1 font-display text-xl font-bold">{{ $user->created_at?->format('d/m/Y') ?? '—' }}</dd>
        </div>
        <div class="border-t-2 border-tinta pt-3">
            <dt class="text-sm font-semibold text-tinta-suave">Compras</dt>
            <dd class="mt-1 font-display text-xl font-bold">{{ $user->orders->count() }}</dd>
        </div>
        <div class="border-t-2 border-tinta pt-3">
            <dt class="text-sm font-semibold text-tinta-suave">Total gastado</dt>
            <dd class="mt-1 font-display text-xl font-bold">${{ number_format($totalSpent, 2, ',', '.') }}</dd>
        </div>
    </dl>

    <section class="mt-10">
        <h2 class="font-display text-2xl font-semibold">Compras</h2>

        @forelse ($user->orders as $order)
            <article class="mt-6 border border-tinta/20 bg-white">
                <header class="flex flex-wrap items-center justify-between gap-2 border-b border-tinta/10 bg-papel-hondo px-4 py-3">
                    <h3 class="font-semibold">
                        Compra #{{ $order->order_id }}
                        <span class="font-normal text-tinta-suave">·
                            <time datetime="{{ $order->paid_at?->format('Y-m-d\TH:i') }}">
                                {{ $order->paid_at?->format('d/m/Y H:i') ?? 'Sin fecha de pago' }}
                            </time>
                        </span>
                    </h3>
                    <span @class([
                        'px-2 py-0.5 text-xs font-semibold',
                        'bg-amber-100 text-amber-800' => $order->status === 'pagada',
                        'bg-sky-100 text-sky-800' => $order->status === 'enviada',
                        'bg-green-100 text-green-800' => $order->status === 'entregada',
                    ])>
                        {{ ucfirst($order->status) }}
                    </span>
                </header>

                <div class="overflow-x-auto">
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
            </article>
        @empty
            <p class="mt-4 border border-dashed border-tinta/30 p-6 text-center text-tinta-suave">
                Este usuario todavía no hizo ninguna compra.
            </p>
        @endforelse
    </section>
</x-layouts.admin>
