<x-layouts.main>
    <x-slot:title>Editar perfil</x-slot:title>

    <a href="{{ route('profile.show') }}" class="text-sm font-semibold text-arcilla hover-linea">← Volver a mi perfil</a>

    <h1 class="mt-4 font-display text-3xl font-bold">Editar perfil</h1>

    <div class="mt-8 grid gap-10 lg:grid-cols-2">
        <section aria-labelledby="datos-titulo">
            <h2 id="datos-titulo" class="font-display text-xl font-semibold">Tus datos</h2>

            <form action="{{ route('profile.update') }}" method="post" class="mt-4 border border-tinta/20 bg-white p-5" novalidate>
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold">Nombre</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        @class(['mt-1 w-full border border-tinta/30 px-3 py-2', 'border-red-500' => $errors->has('name')])
                        @error('name') aria-invalid="true" aria-describedby="error-name" @enderror
                    >
                    @error('name')
                        <p id="error-name" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label for="email" class="block text-sm font-semibold">Correo electrónico</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        @class(['mt-1 w-full border border-tinta/30 px-3 py-2', 'border-red-500' => $errors->has('email')])
                        @error('email') aria-invalid="true" aria-describedby="error-email" @enderror
                    >
                    @error('email')
                        <p id="error-email" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-solido mt-5 px-5 py-2">Guardar datos</button>
            </form>
        </section>

        <section aria-labelledby="password-titulo">
            <h2 id="password-titulo" class="font-display text-xl font-semibold">Contraseña</h2>

            <form action="{{ route('profile.password.update') }}" method="post" class="mt-4 border border-tinta/20 bg-white p-5" novalidate>
                @csrf

                <div>
                    <label for="current_password" class="block text-sm font-semibold">Contraseña actual</label>
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        autocomplete="current-password"
                        @class(['mt-1 w-full border border-tinta/30 px-3 py-2', 'border-red-500' => $errors->password->has('current_password')])
                        @error('current_password', 'password') aria-invalid="true" aria-describedby="error-current-password" @enderror
                    >
                    @error('current_password', 'password')
                        <p id="error-current-password" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label for="password" class="block text-sm font-semibold">Contraseña nueva</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="new-password"
                        @class(['mt-1 w-full border border-tinta/30 px-3 py-2', 'border-red-500' => $errors->password->has('password')])
                        @error('password', 'password') aria-invalid="true" aria-describedby="error-password" @enderror
                    >
                    @error('password', 'password')
                        <p id="error-password" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label for="password_confirmation" class="block text-sm font-semibold">Repetí la contraseña nueva</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        autocomplete="new-password"
                        class="mt-1 w-full border border-tinta/30 px-3 py-2"
                    >
                </div>

                <button type="submit" class="btn-solido mt-5 px-5 py-2">Cambiar contraseña</button>
            </form>
        </section>
    </div>
</x-layouts.main>
