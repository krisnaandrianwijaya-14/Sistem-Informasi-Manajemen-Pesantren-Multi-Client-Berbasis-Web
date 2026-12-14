<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Persetujuan Izin Santri</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <main class="mx-auto max-w-xl px-4 py-10">
        <form method="POST" action="{{ $signedActionUrl }}" class="rounded-xl border border-slate-200 bg-white p-6">
            @csrf
            <h1 class="text-xl font-semibold">Persetujuan Pengasuh</h1>
            <p class="mt-1 text-sm text-slate-500">Silakan tinjau rincian izin sebelum menentukan keputusan.</p>

            @if ($errors->any())
                <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <dl class="mt-6 space-y-3 text-sm">
                <div><dt class="text-slate-500">Santri</dt><dd class="font-semibold">{{ $permit->displayStudentName() }}</dd></div>
                <div><dt class="text-slate-500">Kode Izin</dt><dd class="font-mono text-emerald-700">{{ $permit->permit_code }}</dd></div>
                <div><dt class="text-slate-500">Tujuan dan alasan</dt><dd>{{ $permit->destination }} &middot; {{ $permit->reason }}</dd></div>
                <div><dt class="text-slate-500">Jadwal</dt><dd>{{ $permit->start_at?->format('d/m/Y H:i') }} s.d. {{ $permit->end_at?->format('d/m/Y H:i') }}</dd></div>
            </dl>

            <div class="mt-6">
                <label for="approval-notes" class="mb-1 block text-sm font-medium">Catatan keputusan</label>
                <textarea id="approval-notes" name="notes" rows="3" class="min-h-[96px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>

            <div class="mt-5 grid gap-2 sm:grid-cols-2">
                <button type="submit" name="decision" value="reject" class="min-h-[44px] rounded-lg border border-rose-300 px-4 text-sm font-semibold text-rose-700 hover:bg-rose-50">Tolak Izin</button>
                <button type="submit" name="decision" value="approve" class="min-h-[44px] rounded-lg bg-emerald-700 px-4 text-sm font-semibold text-white hover:bg-emerald-800">Setujui Izin</button>
            </div>
        </form>
    </main>
</body>
</html>
