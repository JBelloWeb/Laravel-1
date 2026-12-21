<x-layouts.main>
    <x-slot:title>Carrito</x-slot:title>

    <header>
        <h1 class="font-display text-3xl font-bold">Tu carrito</h1>
        <p class="mt-1 text-tinta-suave">Revisá los libros y las cantidades antes de pagar.</p>
    </header>

    @if ($errors->any())
        <div class="mt-6 border-l-4 border-red-700 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($items->isEmpty())
        <section class="mt-8 border border-dashed border-tinta/30 p-8 text-center">
            <p class="text-tinta-suave">Tu carrito está vacío.</p>
            <a href="{{ route('books.index') }}" class="btn-solido mt-4 inline-block px-5 py-2">Ver el catálogo</a>
        </section>
    @else
        <div class="relative mt-8 overflow-x-auto border border-tinta/20 bg-white">
            <table class="w-full text-left text-sm">
                <caption class="sr-only">Libros en tu carrito</caption>
                <thead class="border-b border-tinta/10 bg-papel-hondo text-xs font-semibold uppercase tracking-wide text-tinta-suave">
                    <tr>
                        <th scope="col" class="px-4 py-3">Libro</th>
                        <th scope="col" class="px-4 py-3 text-right">Precio</th>
                        <th scope="col" class="px-4 py-3">Cantidad</th>
                        <th scope="col" class="px-4 py-3 text-right">Subtotal</th>
                        <th scope="col" class="px-4 py-3"><span class="sr-only">Acciones</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-tinta/10">
                    @foreach ($items as $item)
                        <tr>
                            <th scope="row" class="px-4 py-3 font-semibold">
                                <a href="{{ route('books.show', ['id' => $item->book_id]) }}" class="hover-linea">
                                    {{ $item->book->title }}
                                </a>
                                <span class="block text-xs font-normal text-tinta-suave">{{ $item->book->author }}</span>
                            </th>
                            <td class="px-4 py-3 text-right">${{ number_format($item->book->price, 2, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <form
                                    action="{{ route('cart.update', ['id' => $item->cart_item_id]) }}"
                                    method="post"
                                    class="flex items-center gap-2"
                                    novalidate
                                >
                                    @csrf
                                    <label for="quantity-{{ $item->cart_item_id }}" class="sr-only">
                                        Cantidad de {{ $item->book->title }}
                                    </label>
                                    <input
                                        type="number"
                                        id="quantity-{{ $item->cart_item_id }}"
                                        name="quantity"
                                        value="{{ $item->quantity }}"
                                        class="w-20 border border-tinta/30 px-2 py-1"
                                    >
                                    <button type="submit" class="btn-linea px-3 py-1">Actualizar</button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right">${{ number_format($item->subtotal(), 2, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('cart.destroy', ['id' => $item->cart_item_id]) }}" method="post">
                                    @csrf
                                    <button type="submit" class="font-semibold text-red-700 hover-linea">
                                        Quitar<span class="sr-only"> {{ $item->book->title }}</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="border-t border-tinta/20 text-base font-semibold">
                    <tr>
                        <th scope="row" colspan="3" class="px-4 py-3 text-right">Total</th>
                        <td class="px-4 py-3 text-right text-arcilla">${{ number_format($total, 2, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-6 flex flex-wrap items-start justify-between gap-4">
            <form action="{{ route('cart.clear') }}" method="post">
                @csrf
                <button type="submit" class="btn-linea px-4 py-2">Vaciar carrito</button>
            </form>

            <div class="text-right">
                <form action="{{ route('checkout.store') }}" method="post">
                    @csrf
                    <button type="submit" class="btn-solido px-6 py-3">Pagar con Mercado Pago</button>
                </form>
                <p class="mt-2 text-sm text-tinta-suave">Vas a completar el pago en Mercado Pago (modo de prueba). Al terminar, volvé a <strong>Mis compras</strong> para ver el estado.</p>
            </div>
        </div>
    @endif
</x-layouts.main>
