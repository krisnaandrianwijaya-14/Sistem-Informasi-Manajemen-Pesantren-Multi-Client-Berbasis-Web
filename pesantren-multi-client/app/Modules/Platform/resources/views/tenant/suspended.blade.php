<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Ditangguhkan - {{ $client->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-sm border border-slate-200 p-8 text-center">
        <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center text-2xl font-bold">
            !
        </div>
        <h1 class="text-xl font-bold text-slate-900 mb-2">Masa Aktif Layanan Berakhir</h1>
        <p class="text-sm text-slate-600 mb-6">
            Akses operasional untuk <span class="font-semibold text-slate-800">{{ $client->name }}</span> lagi ditangguhkan sementara karena masa uji coba atau paket langganan sudah habis. Hubungi Admin Pesantren buat ngelanjutin perpanjangan layanan.
        </p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition">
                Keluar Sistem
            </button>
        </form>
    </div>
</body>
</html>
