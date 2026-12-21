<x-layouts.main>
    <x-slot:title>Mi perfil</x-slot:title>

    <header class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-3xl font-bold">Mi perfil</h1>
            <p class="mt-1 text-tinta-suave">Tus datos y tus compras en Librería Sempere.</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="btn-linea px-4 py-2 text-sm font-semibold">Editar mis datos</a>
    </header>

    <section aria-labelledby="datos-titulo" class="mt-8">
        <h2 id="datos-titulo" class="sr-only">Datos de la cuenta</h2>
        <dl class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div class="border-t-2 border-tinta pt-3">
                <dt class="text-sm font-semibold text-tinta-suave">Nombre</dt>
                <dd class="mt-1 font-display text-xl font-bold">{{ $user->name }}</dd>
            </div>
            <div class="border-t-2 border-tinta pt-3">
                <dt class="text-sm font-semibold text-tinta-suave">Correo</dt>
                <dd class="mt-1 break-all font-display text-xl font-bold">{{ $user->email }}</dd>
            </div>
            <div class="border-t-2 border-tinta pt-3">
                <dt class="text-sm font-semibold text-tinta-suave">Cliente desde</dt>
                <dd class="mt-1 font-display text-xl font-bold">
                    <time datetime="{{ $user->created_at?->format('Y-m-d') }}">
                        {{ $user->created_at?->translatedFormat('F \d\e Y') ?? '—' }}
                    </time>
                </dd>
            </div>
            <div class="border-t-2 border-tinta pt-3">
                <dt class="text-sm font-semibold text-tinta-suave">Total en compras pagadas</dt>
                <dd class="mt-1 font-display text-xl font-bold">${{ number_format($totalSpent, 2, ',', '.') }}</dd>
            </div>
        </dl>
    </section>

    <section aria-labelledby="compras-titulo" class="mt-12">
        <div class="flex flex-wrap items-baseline justify-between gap-2">
            <h2 id="compras-titulo" class="font-display text-2xl font-semibold">Últimas compras</h2>
            @if ($ordersCount > 0)
                <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-arcilla hover-linea">
                    Ver las {{ $ordersCount }} compras
                </a>
            @endif
        </div>

        <ul class="mt-4 divide-y divide-tinta/10 border-y border-tinta/20">
            @forelse ($latestOrders as $order)
                <li class="flex flex-wrap items-center justify-between gap-2 py-3">
                    <a href="{{ route('orders.show', ['id' => $order->order_id]) }}" class="font-semibold hover-linea">
                        Compra #{{ $order->order_id }}
                    </a>
                    <time datetime="{{ $order->created_at?->format('Y-m-d') }}" class="text-sm text-tinta-suave">
                        {{ $order->created_at?->format('d/m/Y') }}
                    </time>
                    <x-order-status :status="$order->status" />
                    <span class="font-semibold">${{ number_format($order->total, 2, ',', '.') }}</span>
                </li>
            @empty
                <li class="py-6 text-center text-tinta-suave">
                    Todavía no hiciste compras.
                    <a href="{{ route('books.index') }}" class="font-semibold text-arcilla hover-linea">Mirá el catálogo</a>.
                </li>
            @endforelse
        </ul>
    </section>
</x-layouts.main>
