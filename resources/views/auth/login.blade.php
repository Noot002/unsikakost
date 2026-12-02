<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-semibold text-slate-900">Masuk ke UnsikaKost</h1>
        <p class="mt-1 text-sm text-slate-500">Gunakan akun mahasiswa, pemilik, atau admin.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4 flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-teal-700 shadow-sm focus:ring-teal-600" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-teal-700 underline hover:text-teal-900" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        <div class="mt-5 flex items-center justify-between">
            <a class="text-sm text-slate-600 hover:text-teal-700" href="{{ route('register') }}">Belum punya akun? Daftar</a>
            <x-primary-button>Masuk</x-primary-button>
        </div>
    </form>
</x-guest-layout>
