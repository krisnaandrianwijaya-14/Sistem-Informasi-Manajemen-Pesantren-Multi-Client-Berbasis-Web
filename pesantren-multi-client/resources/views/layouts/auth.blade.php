<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 p-4">
    <main class="w-full max-w-sm rounded-xl border border-zinc-200 border-t-4 border-t-emerald-800 bg-white p-6 shadow-sm">
        <div class="mb-6 flex justify-center"><x-app-logo /></div>
        {{ $slot }}
    </main>
    @fluxScripts
</body>
</html>
