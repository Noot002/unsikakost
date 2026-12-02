<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'UnsikaKost') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-teal-50 font-sans text-slate-900 antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <a href="{{ route('katalog.index') }}" class="text-3xl font-bold tracking-tight text-teal-700">UnsikaKost</a>
        <p class="mt-1 text-sm text-teal-800/70">Direktori kos di sekitar kampus Unsika</p>

        <div class="mt-6 w-full max-w-md overflow-hidden rounded-2xl bg-white px-6 py-6 shadow-lg">
            {{ $slot }}
        </div>

        <a href="{{ route('katalog.index') }}" class="mt-6 text-sm text-teal-700 hover:underline">&larr; Kembali ke katalog</a>
    </div>
</body>
</html>
