<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'UnsikaKost' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <header class="bg-teal-700 text-white shadow">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-4">
            <a href="{{ route('katalog.index') }}" class="text-xl font-bold tracking-tight">UnsikaKost</a>
            <nav class="flex items-center gap-4 text-sm">
                <a href="{{ route('katalog.index') }}" class="hover:text-teal-100">Katalog</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-teal-100">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="hover:text-teal-100">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-teal-100">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-md bg-white px-3 py-2 font-semibold text-teal-700 hover:bg-teal-50">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white py-6 text-center text-sm text-slate-500">
        UnsikaKost — direktori kos di sekitar kampus Unsika.
    </footer>
</body>
</html>
