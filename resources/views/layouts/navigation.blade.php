<nav class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('katalog.index') }}" class="text-lg font-bold text-teal-700">UnsikaKost</a>
            <a href="{{ route('katalog.index') }}" class="text-sm text-slate-600 hover:text-teal-700">Katalog</a>
            <a href="{{ route('dashboard') }}" class="text-sm text-slate-600 hover:text-teal-700">Dashboard</a>
        </div>

        <div class="flex items-center gap-4 text-sm">
            <a href="{{ route('profile.edit') }}" class="text-slate-600 hover:text-teal-700">{{ Auth::user()->name }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-md bg-slate-100 px-3 py-1.5 font-medium text-slate-700 hover:bg-slate-200">Keluar</button>
            </form>
        </div>
    </div>
</nav>
