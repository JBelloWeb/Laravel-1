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
            <dt class="text-sm font-semibold text-tinta-suave">Total cobrado</dt>
            <dd class="mt-1 font-display text-xl font-bold">${{ number_format($totalSpent, 2, ',', '.') }}</dd>
        </div>
    </dl>

    <section aria-labelledby="compras-titulo" class="mt-10">
        <h2 id="compras-titulo" class="font-display text-2xl font-semibold">Compras</h2>

        @forelse ($user->orders as $order)
            <article class="mt-6 border border-tinta/20 bg-white">
                <header class="flex flex-wrap items-center justify-between gap-2 border-b border-tinta/10 bg-papel-hondo px-4 py-3">
                    <h3 class="font-semibold">
                        Compra #{{ $order->order_id }}
                        <span class="font-normal text-tinta-suave">·
                            @if ($order->paid_at)
                                <time datetime="{{ $order->paid_at->format('Y-m-d\TH:i') }}">
                                    {{ $order->paid_at->format('d/m/Y H:i') }}
                                </time>
                            @else
                                Sin pagar
                            @endif
                        </span>
                    </h3>
                    <x-order-status :status="$order->status" />
                </header>

                <x-order-items :order="$order" />
            </article>
        @empty
            <p class="mt-4 border border-dashed border-tinta/30 p-6 text-center text-tinta-suave">
                Este usuario todavía no hizo ninguna compra.
            </p>
        @endforelse
    </section>
</x-layouts.admin>
