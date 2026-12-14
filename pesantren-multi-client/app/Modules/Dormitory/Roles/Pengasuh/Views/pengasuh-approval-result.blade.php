<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Persetujuan Izin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <main class="mx-auto max-w-xl px-4 py-12">
        <section class="rounded-xl border border-emerald-200 bg-white p-6 text-center">
            <h1 class="text-xl font-semibold text-emerald-800">{{ $message }}</h1>
            <p class="mt-2 font-mono text-sm text-slate-600">{{ $permit->permit_code }}</p>
            <p class="mt-4 text-sm text-slate-700">{{ $permit->statusLabel() }}</p>
        </section>
    </main>
</body>
</html>
