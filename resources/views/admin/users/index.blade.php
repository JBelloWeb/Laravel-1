<x-layouts.admin>
    <x-slot:title>Usuarios</x-slot:title>

    <header>
        <h1 class="font-display text-3xl font-bold">Usuarios</h1>
        <p class="mt-1 text-tinta-suave">Cuentas registradas en el sitio y sus compras.</p>
    </header>

    @if ($users->isEmpty())
        <p class="mt-8 border border-dashed border-tinta/30 p-8 text-center text-tinta-suave">
            Todavía no hay usuarios registrados.
        </p>
    @else
        <div class="mt-8 overflow-x-auto border border-tinta/20 bg-white">
            <table class="w-full text-left text-sm">
                <caption class="sr-only">Listado de usuarios registrados</caption>
                <thead class="border-b border-tinta/10 bg-papel-hondo text-xs font-semibold uppercase tracking-wide text-tinta-suave">
                    <tr>
                        <th scope="col" class="px-4 py-3">Nombre</th>
                        <th scope="col" class="px-4 py-3">Email</th>
                        <th scope="col" class="px-4 py-3">Rol</th>
                        <th scope="col" class="px-4 py-3">Compras</th>
                        <th scope="col" class="px-4 py-3">Alta</th>
                        <th scope="col" class="px-4 py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-tinta/10">
                    @foreach ($users as $user)
                        <tr>
                            <th scope="row" class="px-4 py-3 font-semibold">{{ $user->name }}</th>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                <span @class([
                                    'px-2 py-0.5 text-xs font-semibold',
                                    'bg-tinta text-papel' => $user->role === 'admin',
                                    'bg-papel-hondo text-tinta' => $user->role !== 'admin',
                                ])>
                                    {{ $user->role === 'admin' ? 'Administrador' : 'Cliente' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ $user->orders_count }}</td>
                            <td class="px-4 py-3">
                                <time datetime="{{ $user->created_at?->format('Y-m-d') }}">
                                    {{ $user->created_at?->format('d/m/Y') ?? '—' }}
                                </time>
                            </td>
                            <td class="px-4 py-3">
                                <a
                                    href="{{ route('admin.users.show', ['id' => $user->id]) }}"
                                    class="font-semibold text-arcilla hover-linea"
                                >
                                    Ver detalle<span class="sr-only"> de {{ $user->name }}</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $users->links() }}
        </div>
    @endif
</x-layouts.admin>
