<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard UnsikaKost' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <div class="mx-auto flex max-w-7xl">
        <aside class="hidden min-h-screen w-64 flex-col bg-teal-800 p-4 text-teal-50 md:flex">
            <a href="{{ route('katalog.index') }}" class="mb-6 px-2 text-xl font-bold">UnsikaKost</a>

            <nav class="space-y-1 text-sm">
                @if (auth()->user()->isPemilik())
                    <a href="{{ route('pemilik.dashboard') }}" class="block rounded-md px-3 py-2 hover:bg-teal-700">Dashboard</a>
                    <a href="{{ route('pemilik.kos.index') }}" class="block rounded-md px-3 py-2 hover:bg-teal-700">Kos</a>
                    <a href="{{ route('pemilik.penghuni.index') }}" class="block rounded-md px-3 py-2 hover:bg-teal-700">Penghuni</a>
                    <a href="{{ route('pemilik.transaksi.index') }}" class="block rounded-md px-3 py-2 hover:bg-teal-700">Transaksi</a>
                @elseif (auth()->user()->isAdmin())
                    <a href="{{ route('admin.verifikasi.index') }}" class="block rounded-md px-3 py-2 hover:bg-teal-700">Verifikasi Kos</a>
                @else
                    <a href="{{ route('riwayat.index') }}" class="block rounded-md px-3 py-2 hover:bg-teal-700">Riwayat Saya</a>
                @endif
                <a href="{{ route('katalog.index') }}" class="block rounded-md px-3 py-2 hover:bg-teal-700">Katalog Publik</a>
                <a href="{{ route('profile.edit') }}" class="block rounded-md px-3 py-2 hover:bg-teal-700">Profil</a>
            </nav>

            <div class="mt-auto border-t border-teal-700 pt-4 text-xs text-teal-200">
                <div class="font-semibold text-white">{{ auth()->user()->name }}</div>
                <div class="capitalize">{{ auth()->user()->role }}</div>
            </div>
        </aside>

        <div class="flex min-h-screen flex-1 flex-col">
            <header class="flex items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 py-3">
                <div class="flex items-center gap-3">
                    <a href="{{ route('katalog.index') }}" class="font-bold text-teal-700 md:hidden">UnsikaKost</a>
                    <span class="hidden text-sm text-slate-500 md:block">Ruang kerja {{ auth()->user()->role }}</span>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <a href="{{ route('katalog.index') }}" class="text-slate-600 hover:text-teal-700">Katalog</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-md bg-slate-100 px-3 py-2 font-medium text-slate-700 hover:bg-slate-200">Keluar</button>
                    </form>
                </div>
            </header>

            <main class="flex-1 px-4 py-6">
                @if (session('status'))
                    <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
