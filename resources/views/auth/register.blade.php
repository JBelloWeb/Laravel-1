<x-layouts.main>
    <x-slot:title>Crear cuenta</x-slot:title>

    <div class="mx-auto max-w-md">
        <h1 class="font-display text-3xl font-bold">Crear cuenta</h1>
        <p class="mt-2 text-tinta-suave">
            Registrate para dejar reseñas de los libros.
        </p>

        <form action="{{ route('auth.register.process') }}" method="post" class="mt-6 border border-tinta/20 p-6" novalidate>
            @csrf

            @if ($errors->any())
                <div class="mb-4 border-l-4 border-red-700 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
                    <p class="font-semibold">No pudimos crear tu cuenta:</p>
                    <ul class="mt-1 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label for="name" class="block text-sm font-semibold">Nombre</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    autocomplete="name"
                    value="{{ old('name') }}"
                    @class([
                        'mt-1 w-full border border-tinta/30 px-3 py-2',
                        'border-red-500' => $errors->has('name'),
                    ])
                >
                @error('name')
                    <p id="error-name" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-4">
                <label for="email" class="block text-sm font-semibold">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    autocomplete="email"
                    value="{{ old('email') }}"
                    @class([
                        'mt-1 w-full border border-tinta/30 px-3 py-2',
                        'border-red-500' => $errors->has('email'),
                    ])
                >
                @error('email')
                    <p id="error-email" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-4">
                <label for="password" class="block text-sm font-semibold">Contraseña</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    @class([
                        'mt-1 w-full border border-tinta/30 px-3 py-2',
                        'border-red-500' => $errors->has('password'),
                    ])
                >
                <p id="help-password" class="mt-1 text-xs text-tinta-suave">Mínimo 8 caracteres.</p>
                @error('password')
                    <p id="error-password" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-4">
                <label for="password_confirmation" class="block text-sm font-semibold">Repetí la contraseña</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    class="mt-1 w-full border border-tinta/30 px-3 py-2"
                >
            </div>

            <button type="submit" class="btn-solido mt-6 w-full px-5 py-3">
                Crear cuenta
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-tinta-suave">
            ¿Ya tenés cuenta?
            <a href="{{ route('auth.login.form') }}" class="font-semibold text-arcilla hover-linea">Iniciá sesión</a>
        </p>
    </div>
</x-layouts.main>
