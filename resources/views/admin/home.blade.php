<x-layouts.admin>
    <x-slot:title>Dashboard</x-slot:title>

    <header class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-3xl font-bold">Dashboard</h1>
            <p class="mt-1 text-tinta-suave">Ventas y contenido del sitio.</p>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="btn-solido px-4 py-2">Crear entrada</a>
    </header>

    <section aria-labelledby="ventas-titulo" class="mt-8">
        <h2 id="ventas-titulo" class="font-display text-xl font-semibold">Ventas</h2>

        <dl class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div class="border-t-2 border-tinta pt-3">
                <dt class="text-sm font-semibold text-tinta-suave">Facturación total</dt>
                <dd class="mt-1 font-display text-3xl font-bold text-green-700">${{ number_format($sales['revenue'], 2, ',', '.') }}</dd>
            </div>
            <div class="border-t-2 border-tinta pt-3">
                <dt class="text-sm font-semibold text-tinta-suave">Ventas cobradas</dt>
                <dd class="mt-1 font-display text-3xl font-bold">{{ $sales['paidOrders'] }}</dd>
            </div>
            <div class="border-t-2 border-tinta pt-3">
                <dt class="text-sm font-semibold text-tinta-suave">Pendientes de pago</dt>
                <dd class="mt-1 font-display text-3xl font-bold">{{ $sales['pendingOrders'] }}</dd>
            </div>
            <div class="border-t-2 border-tinta pt-3">
                <dt class="text-sm font-semibold text-tinta-suave">Clientes registrados</dt>
                <dd class="mt-1 font-display text-3xl font-bold">{{ $sales['customers'] }}</dd>
            </div>
        </dl>
    </section>

    <div class="mt-10 grid gap-10 lg:grid-cols-2">
        <section aria-labelledby="meses-titulo">
            <h2 id="meses-titulo" class="font-display text-xl font-semibold">Facturación por mes</h2>

            @if ($bestMonth)
                <p class="mt-2 border-l-4 border-arcilla bg-white px-4 py-3 text-sm">
                    Mes con mayor facturación:
                    <strong>{{ ucfirst($bestMonth['month']->translatedFormat('F Y')) }}</strong>
                    (${{ number_format($bestMonth['revenue'], 2, ',', '.') }})
                </p>

                <table class="mt-4 w-full text-left text-sm">
                    <caption class="sr-only">Facturación de cada mes</caption>
                    <thead class="text-xs font-semibold uppercase tracking-wide text-tinta-suave">
                        <tr>
                            <th scope="col" class="py-2">Mes</th>
                            <th scope="col" class="py-2"><span class="sr-only">Gráfico</span></th>
                            <th scope="col" class="py-2 text-right">Facturación</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-tinta/10">
                        @foreach ($revenueByMonth as $month => $revenue)
                            <tr>
                                <th scope="row" class="py-2 pr-4 font-normal whitespace-nowrap">
                                    {{ ucfirst(\Illuminate\Support\Carbon::parse($month . '-01')->translatedFormat('F Y')) }}
                                </th>
                                <td class="w-1/2 py-2" aria-hidden="true">
                                    <span class="block h-3 bg-arcilla" style="width: {{ round($revenue / $maxMonthRevenue * 100) }}%"></span>
                                </td>
                                <td class="py-2 pl-4 text-right whitespace-nowrap">${{ number_format($revenue, 2, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="mt-4 border border-dashed border-tinta/30 p-6 text-center text-tinta-suave">Todavía no hay ventas cobradas.</p>
            @endif
        </section>

        <section aria-labelledby="top-libros-titulo">
            <h2 id="top-libros-titulo" class="font-display text-xl font-semibold">Libros más vendidos</h2>

            @if ($bestSellingBooks->isEmpty())
                <p class="mt-4 border border-dashed border-tinta/30 p-6 text-center text-tinta-suave">Todavía no hay ventas cobradas.</p>
            @else
                <ol class="mt-4 divide-y divide-tinta/10 border-y border-tinta/20">
                    @foreach ($bestSellingBooks as $item)
                        <li class="flex items-center justify-between gap-4 py-3">
                            <span>
                                <span class="mr-2 font-display font-bold text-arcilla">{{ $loop->iteration }}.</span>
                                <a href="{{ route('books.show', ['id' => $item->book_id]) }}" class="hover-linea">
                                    {{ $item->book?->title ?? 'Libro no disponible' }}
                                </a>
                            </span>
                            <span class="text-sm font-semibold whitespace-nowrap">{{ $item->units_sold }} u.</span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>
    </div>

    <section aria-labelledby="contenido-titulo" class="mt-10">
        <h2 id="contenido-titulo" class="font-display text-xl font-semibold">Contenido</h2>

        <dl class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div class="border-t-2 border-tinta pt-3">
                <dt class="text-sm font-semibold text-tinta-suave">Entradas totales</dt>
                <dd class="mt-1 font-display text-3xl font-bold">{{ $stats['posts'] }}</dd>
            </div>
            <div class="border-t-2 border-tinta pt-3">
                <dt class="text-sm font-semibold text-tinta-suave">Entradas publicadas</dt>
                <dd class="mt-1 font-display text-3xl font-bold">{{ $stats['publishedPosts'] }}</dd>
            </div>
            <div class="border-t-2 border-tinta pt-3">
                <dt class="text-sm font-semibold text-tinta-suave">Libros en catálogo</dt>
                <dd class="mt-1 font-display text-3xl font-bold">{{ $stats['books'] }}</dd>
            </div>
            <div class="border-t-2 border-tinta pt-3">
                <dt class="text-sm font-semibold text-tinta-suave">Reseñas de lectores</dt>
                <dd class="mt-1 font-display text-3xl font-bold">{{ $stats['reviews'] }}</dd>
            </div>
        </dl>
    </section>

    <section aria-labelledby="acciones-titulo" class="mt-10">
        <h2 id="acciones-titulo" class="font-display text-xl font-semibold">Accesos rápidos</h2>
        <ul class="mt-4 flex flex-wrap gap-4 text-sm font-semibold">
            <li><a href="{{ route('admin.posts.index') }}" class="btn-linea px-4 py-2">Administrar entradas</a></li>
            <li><a href="{{ route('admin.users.index') }}" class="btn-linea px-4 py-2">Ver usuarios</a></li>
            <li><a href="{{ route('posts.index') }}" class="btn-linea px-4 py-2">Ver el blog público</a></li>
            <li><a href="{{ route('books.index') }}" class="btn-linea px-4 py-2">Ver el catálogo</a></li>
        </ul>
    </section>
</x-layouts.admin>
