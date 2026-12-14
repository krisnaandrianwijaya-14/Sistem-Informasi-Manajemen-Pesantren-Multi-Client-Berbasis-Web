<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Pondok Pesantren - SiSantri</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen py-10 px-4">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <div class="mb-6">
            <span class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Registrasi Mitra</span>
            <h1 class="text-2xl font-bold text-slate-900 mt-1">Daftarkan Pondok Pesantren</h1>
            <p class="text-sm text-slate-600 mt-1">Isi data lembaga dan penanggung jawab untuk mendapatkan akses uji coba gratis selama 14 hari.</p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('tenant.register.store') }}" class="space-y-6">
            @csrf

            <div class="border-b border-slate-100 pb-6 space-y-4">
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">1. Identitas Pesantren</h2>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Pondok Pesantren *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Pondok Pesantren Al-Munawwir" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Slug URL Portal *</label>
                        <input type="text" name="slug" value="{{ old('slug') }}" required placeholder="ponpes-al-munawwir" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                        <p class="text-xs text-slate-500 mt-1">Akses portal: {{ url('/') }}/<strong>slug-anda</strong></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">NSP / Nomor Izin Operasional</label>
                        <input type="text" name="nsp" value="{{ old('nsp') }}" placeholder="510035100001" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Kota / Kabupaten *</label>
                        <input type="text" name="city" value="{{ old('city') }}" required placeholder="Banyuwangi" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Estimasi Jumlah Santri</label>
                        <input type="number" name="estimated_students" value="{{ old('estimated_students') }}" placeholder="250" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap *</label>
                    <textarea name="address" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('address') }}</textarea>
                </div>
            </div>

            <div class="space-y-4">
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">2. Penanggung Jawab & Akun Admin</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Penanggung Jawab *</label>
                        <input type="text" name="pic_name" value="{{ old('pic_name') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Jabatan di Pesantren *</label>
                        <input type="text" name="pic_position" value="{{ old('pic_position') }}" required placeholder="Kepala Tata Usaha / Sekretaris" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nomor WhatsApp Aktif *</label>
                        <input type="text" name="pic_phone" value="{{ old('pic_phone') }}" required placeholder="081234567890" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Email Resmi (Untuk Login & Notifikasi) *</label>
                        <input type="email" name="pic_email" value="{{ old('pic_email') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Password Akun Admin *</label>
                        <input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password *</label>
                        <input type="password" name="password_confirmation" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                </div>
            </div>

            <div class="pt-2 flex items-center justify-between">
                <a href="{{ route('login') }}" class="text-sm text-slate-600 hover:text-slate-900">Sudah punya akun? Masuk</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                    Kirim Pendaftaran
                </button>
            </div>
        </form>
    </div>
</body>
</html>
