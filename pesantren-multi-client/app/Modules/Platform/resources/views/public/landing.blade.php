<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SiSantri ΓÇö Sistem Informasi & Layanan Digital Santri</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased selection:bg-emerald-800 selection:text-white">

    @php
        $registerUrl = \Illuminate\Support\Facades\Route::has('tenant.register') ? route('tenant.register') : url('/daftar-pesantren');
        $loginUrl = \Illuminate\Support\Facades\Route::has('login') ? route('login') : url('/login');
    @endphp

    {{-- 1. NAVBAR --}}
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="#beranda" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-[#0D4A30] text-white font-extrabold flex items-center justify-center text-sm shadow-xs">
                    S
                </div>
                <span class="font-extrabold text-base tracking-tight text-slate-900">SiSantri</span>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-xs font-semibold text-slate-600">
                <a href="#beranda" class="hover:text-[#0D4A30] transition">Beranda</a>
                <a href="#layanan" class="hover:text-[#0D4A30] transition">Layanan</a>
                <a href="#peran" class="hover:text-[#0D4A30] transition">Peran</a>
                <a href="#alur" class="hover:text-[#0D4A30] transition">Alur</a>
                <a href="#faq" class="hover:text-[#0D4A30] transition">FAQ</a>
                <a href="#kontak" class="hover:text-[#0D4A30] transition">Kontak</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <a href="{{ $loginUrl }}" class="px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Masuk
                </a>
                <a href="{{ $registerUrl }}" class="px-4 py-2 rounded-lg bg-[#0D4A30] text-white text-xs font-semibold hover:bg-[#093824] transition shadow-xs">
                    Daftarkan Pesantren
                </a>
            </div>
        </div>
    </header>

    {{-- 2. HERO SECTION --}}
    <section id="beranda" class="pt-10 pb-16 md:pt-14 md:pb-20 bg-gradient-to-b from-emerald-50/40 via-white to-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                {{-- Kolom Kiri Hero --}}
                <div class="lg:col-span-6 space-y-5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200/70 text-[11px] font-bold uppercase tracking-wider text-[#0D4A30]">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        Sistem Informasi Pesantren
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-slate-900 leading-[1.15] tracking-tight">
                        Sistem Informasi &amp; <span class="text-[#0D4A30]">Layanan Digital Santri</span>
                    </h1>

                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl">
                        Platform manajemen pesantren multi-client terpadu untuk administrasi data santri, asrama, perizinan keluar-masuk, serta presensi gerbang berbasis QR Code secara real-time.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="{{ $registerUrl }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#0D4A30] text-white text-xs sm:text-sm font-semibold hover:bg-[#093824] transition shadow-sm">
                            Daftarkan Pesantren
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                        <a href="#layanan" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-slate-200 bg-white text-slate-700 text-xs sm:text-sm font-semibold hover:bg-slate-50 transition">
                            Jelajahi Fitur
                        </a>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 pt-2 text-xs font-medium text-slate-500">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-100 text-[#0D4A30] flex items-center justify-center text-[10px] font-bold">Γ£ô</span>
                            Gratis Trial 14 Hari
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-100 text-[#0D4A30] flex items-center justify-center text-[10px] font-bold">Γ£ô</span>
                            Portal Mandiri
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-100 text-[#0D4A30] flex items-center justify-center text-[10px] font-bold">Γ£ô</span>
                            QR Scanner Ready
                        </span>
                    </div>
                </div>

                {{-- Kolom Kanan Hero (Visual Card / Preview Box) --}}
                <div class="lg:col-span-6">
                    <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-6 sm:p-8 shadow-xs">
                        <div class="bg-white rounded-xl border border-slate-200/70 p-5 shadow-xs space-y-4">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                                    <span class="ml-2 text-[11px] font-mono text-slate-400">sisantri.id/al-hikmah/dashboard</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-[#0D4A30] text-[10px] font-bold">AKTIF</span>
                            </div>

                            <div class="grid grid-cols-3 gap-3">
                                <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-100">
                                    <div class="text-[10px] font-semibold text-slate-500">Total Santri</div>
                                    <div class="text-lg font-extrabold text-[#0D4A30] mt-0.5">1.240</div>
                                </div>
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                    <div class="text-[10px] font-semibold text-slate-500">Izin Keluar</div>
                                    <div class="text-lg font-extrabold text-slate-800 mt-0.5">18</div>
                                </div>
                                <div class="p-3 rounded-xl bg-amber-50/70 border border-amber-100">
                                    <div class="text-[10px] font-semibold text-slate-500">Scan Hari Ini</div>
                                    <div class="text-lg font-extrabold text-amber-700 mt-0.5">342</div>
                                </div>
                            </div>

                            <div class="space-y-2 pt-1">
                                <div class="flex items-center justify-between text-xs p-2.5 rounded-lg bg-slate-50">
                                    <span class="font-semibold text-slate-700">Ahmad Fauzan ΓÇó Kamar Al-Farabi 02</span>
                                    <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold">Kembali Tepat Waktu</span>
                                </div>
                                <div class="flex items-center justify-between text-xs p-2.5 rounded-lg bg-slate-50">
                                    <span class="font-semibold text-slate-700">Siti Aisyah ΓÇó Asrama Khadijah 05</span>
                                    <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800 text-[10px] font-bold">Izin Wali Disetujui</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Showcase Banner 3 Kartu di Bawah Hero --}}
            <div class="mt-12 rounded-3xl border-2 border-[#0D4A30] bg-emerald-50/40 p-5 sm:p-7">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 items-stretch">
                    {{-- Kartu 1: Hijau Gelap (Kartu Santri & QR) --}}
                    <div class="rounded-2xl bg-[#0D4A30] text-white p-6 flex flex-col justify-between shadow-sm relative overflow-hidden">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-white/15 text-[10px] font-semibold uppercase tracking-wider">
                                    Kartu Digital
                                </span>
                                <h3 class="text-base font-bold mt-2.5">Identitas &amp; QR Santri</h3>
                                <p class="text-xs text-emerald-100/85 mt-1 leading-relaxed">
                                    Setiap santri memiliki kode QR unik untuk validasi perizinan dan presensi gerbang otomatis.
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-white text-[#0D4A30] p-2 shrink-0 flex items-center justify-center shadow-xs">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M3 3h8v8H3V3zm2 2v4h4V5H5zm8-2h8v8h-8V3zm2 2v4h4V5h-4zM3 13h8v8H3v-8zm2 2v4h4v-4H5zm13-2h3v2h-3v-2zm-5 0h2v4h-2v-4zm2 4h3v4h-3v-4zm3-2h3v6h-3v-6zm-5 4h2v2h-2v-2z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-5 pt-3 border-t border-white/15 flex items-center justify-between text-[11px] text-emerald-100">
                            <span>NIS: 20260412</span>
                            <span class="font-semibold text-lime-300">Terverifikasi</span>
                        </div>
                    </div>

                    {{-- Kartu 2: Putih (Validasi Perizinan) --}}
                    <div class="rounded-2xl bg-white border border-slate-200 p-6 flex flex-col justify-between shadow-xs">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-[#0D4A30] text-[10px] font-bold uppercase">
                                    Izin Keluar
                                </span>
                                <span class="text-[11px] text-slate-400">Real-Time</span>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 mt-3">Persetujuan Berjenjang</h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                Pengajuan izin pulang atau keluar area pondok tercatat lengkap dengan jam keluar dan batas waktu kembali.
                            </p>
                        </div>
                        <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500">Status Surat Izin</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-semibold">Disetujui Pengurus</span>
                        </div>
                    </div>

                    {{-- Kartu 3: Mint Lembut (Integrasi Gateway & Multi-Client) --}}
                    <div class="rounded-2xl bg-emerald-50/90 border border-emerald-200/80 p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold uppercase">
                                    SaaS Multi-Tenant
                                </span>
                                <span class="text-[11px] font-semibold text-[#0D4A30]">Otomatis</span>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 mt-3">Aktivasi &amp; Billing Mandiri</h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                Perpanjangan paket sewa portal terintegrasi dengan payment gateway otomatis tanpa proses manual.
                            </p>
                        </div>
                        <div class="mt-5 pt-3 border-t border-emerald-200/60 flex items-center justify-between text-xs">
                            <span class="text-slate-600">Masa Uji Coba</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white text-[#0D4A30] border border-emerald-200 text-[11px] font-bold">14 Hari Penuh</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. LAYANAN ADMINISTRASI & PEMANTAUAN SANTRI --}}
    <section id="layanan" class="py-16 md:py-24 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                {{-- Sisi Kiri Deskripsi --}}
                <div class="lg:col-span-4 space-y-4">
                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-[#0D4A30] text-[11px] font-bold uppercase tracking-wider">
                        Modul &amp; Layanan
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                        Layanan Administrasi &amp; <span class="text-[#0D4A30]">Pemantauan Santri</span>
                    </h2>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Seluruh kebutuhan pengelolaan kesantrian, asrama, keamanan gerbang, hingga kedisiplinan terintegrasi dalam satu dashboard yang rapi.
                    </p>

                    <div class="pt-2">
                        <a href="{{ $registerUrl }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0D4A30] text-white text-xs font-semibold hover:bg-[#093824] transition">
                            Coba Gratis Sekarang
                        </a>
                    </div>

                    <div class="pt-3 space-y-2">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200/70 text-xs font-medium text-slate-700 w-full">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            Database Terisolasi per Pesantren
                        </div>
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200/70 text-xs font-medium text-slate-700 w-full">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            Riwayat Audit &amp; Log Aktivitas Lengkap
                        </div>
                    </div>
                </div>

                {{-- Sisi Kanan Grid 6 Kartu Layanan --}}
                <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-5 rounded-2xl bg-white border border-slate-200/90 hover:border-emerald-300 transition shadow-2xs">
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-[#0D4A30] flex items-center justify-center mb-3.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">Data Induk Santri</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                            Pencatatan biodata santri, kontak wali, jenjang pendidikan, dan status keaktifan secara terpusat.
                        </p>
                    </div>

                    <div class="p-5 rounded-2xl bg-white border border-slate-200/90 hover:border-emerald-300 transition shadow-2xs">
                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center mb-3.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">Asrama &amp; Kamar</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                            Pengelolaan gedung asrama, kapasitas hunian kamar, dan penempatan santri beserta musyrifnya.
                        </p>
                    </div>

                    <div class="p-5 rounded-2xl bg-white border border-slate-200/90 hover:border-emerald-300 transition shadow-2xs">
                        <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center mb-3.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">Perizinan Keluar-Masuk</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                            Pengajuan izin keluar pondok atau pulang dengan persetujuan pengurus dan batas waktu kembali.
                        </p>
                    </div>

                    <div class="p-5 rounded-2xl bg-white border border-slate-200/90 hover:border-emerald-300 transition shadow-2xs">
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-[#0D4A30] flex items-center justify-center mb-3.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">Presensi Gerbang QR</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                            Pemindaian QR Code di pos keamanan untuk mencatat waktu keluar dan kedatangan santri secara presisi.
                        </p>
                    </div>

                    <div class="p-5 rounded-2xl bg-white border border-slate-200/90 hover:border-emerald-300 transition shadow-2xs">
                        <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center mb-3.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">Catatan Kedisiplinan</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                            Rekam jejak pelanggaran tata tertib, poin kedisiplinan, dan tindak lanjut pembinaan santri.
                        </p>
                    </div>

                    <div class="p-5 rounded-2xl bg-white border border-slate-200/90 hover:border-emerald-300 transition shadow-2xs">
                        <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center mb-3.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">Langganan &amp; Tagihan</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                            Manajemen masa aktif portal tenant dengan pembayaran digital otomatis via Xendit.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. DIRANCANG UNTUK SETIAP PERAN PESANTREN --}}
    <section id="peran" class="py-16 md:py-24 bg-slate-50/70 border-y border-slate-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <span class="inline-block px-3 py-1 rounded-full bg-amber-100/80 text-amber-800 text-[11px] font-bold uppercase tracking-wider">
                    Hak Akses Terstruktur
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                    Dirancang untuk Setiap <span class="text-[#0D4A30]">Peran Pesantren</span>
                </h2>
                <p class="text-sm text-slate-600">
                    Setiap pengelola memiliki ruang kerja dan wewenang yang terpisah demi menjaga keamanan serta ketertiban operasional.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                {{-- Role 1 --}}
                <div class="bg-white rounded-2xl border border-slate-200 border-t-4 border-t-rose-400 p-5 shadow-2xs">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-sm">
                            AP
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 text-[10px] font-bold uppercase">Admin</span>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Admin Pesantren</h3>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Mengatur profil lembaga, mengelola akun operator, memantau modul aktif, serta memperpanjang langganan.
                    </p>
                </div>

                {{-- Role 2 --}}
                <div class="bg-white rounded-2xl border border-slate-200 border-t-4 border-t-emerald-600 p-5 shadow-2xs">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-[#0D4A30] flex items-center justify-center font-bold text-sm">
                            SK
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-[#0D4A30] text-[10px] font-bold uppercase">Kesantrian</span>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Staf Kesantrian</h3>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Mengelola data induk santri, penempatan kamar asrama, persetujuan izin, dan catatan kedisiplinan.
                    </p>
                </div>

                {{-- Role 3 --}}
                <div class="bg-white rounded-2xl border border-slate-200 border-t-4 border-t-amber-400 p-5 shadow-2xs">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center font-bold text-sm">
                            PK
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 text-[10px] font-bold uppercase">Keamanan</span>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Petugas Keamanan</h3>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Melakukan pemindaian QR Code di gerbang untuk memvalidasi surat izin dan mencatat waktu keluar-masuk.
                    </p>
                </div>

                {{-- Role 4 --}}
                <div class="bg-white rounded-2xl border border-slate-200 border-t-4 border-t-indigo-500 p-5 shadow-2xs">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center font-bold text-sm">
                            PP
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-[10px] font-bold uppercase">Pimpinan</span>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Pengasuh / Pimpinan</h3>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Memantau rekapitulasi statistik santri, tingkat kedisiplinan, dan laporan aktivitas pesantren secara menyeluruh.
                    </p>
                </div>
            </div>

            {{-- Info Bar Bawah Kartu Peran --}}
            <div class="mt-6 rounded-xl bg-white border border-slate-200 px-5 py-3 flex items-center justify-center gap-2.5 text-xs text-slate-600 shadow-2xs">
                <span class="w-5 h-5 rounded-md bg-emerald-50 text-[#0D4A30] flex items-center justify-center font-bold">i</span>
                <span>Seluruh akun staf dan pengurus terisolasi otomatis pada portal pesantren masing-masing (<code class="font-mono text-[#0D4A30]">/{slug-pesantren}</code>).</span>
            </div>
        </div>
    </section>

    {{-- 5. DARK FOREST GREEN SHOWCASE: TAMPILAN MODERN, MUDAH DIGUNAKAN --}}
    <section class="py-16 md:py-24 bg-[#0D4A30] text-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-emerald-100 text-[11px] font-bold uppercase tracking-wider">
                    Antarmuka Intuitif
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold">
                    Tampilan Modern, <span class="text-lime-300">Mudah Digunakan</span>
                </h2>
                <p class="text-xs sm:text-sm text-emerald-100/80">
                    Dirancang bersih dan responsif sehingga mudah dioperasikan oleh staf administrasi maupun petugas gerbang.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                {{-- Preview 1 --}}
                <div class="rounded-2xl bg-white/5 border border-white/15 p-4 flex flex-col justify-between">
                    <div class="rounded-xl bg-white p-3.5 text-slate-800 h-28 flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-400">RINGKASAN</span>
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div class="p-2 rounded bg-slate-50">
                                <div class="text-[9px] text-slate-400">Santri Aktif</div>
                                <div class="text-xs font-extrabold text-slate-900">850</div>
                            </div>
                            <div class="p-2 rounded bg-emerald-50">
                                <div class="text-[9px] text-emerald-700">Kamar Terisi</div>
                                <div class="text-xs font-extrabold text-[#0D4A30]">96%</div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3.5 text-center">
                        <h3 class="text-xs font-bold text-white">Dashboard Terpadu</h3>
                        <p class="text-[11px] text-emerald-100/75 mt-0.5">Statistik harian dalam satu layar</p>
                    </div>
                </div>

                {{-- Preview 2 --}}
                <div class="rounded-2xl bg-white/5 border border-white/15 p-4 flex flex-col justify-between">
                    <div class="rounded-xl bg-white p-3.5 text-slate-800 h-28 flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="px-2 py-0.5 rounded bg-emerald-50 text-[#0D4A30] text-[9px] font-bold">IZIN PULANG</span>
                            <span class="text-[9px] text-slate-400">10:15 WIB</span>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">M. Zidan Al-Ghifari</div>
                            <div class="text-[10px] text-slate-500 mt-0.5">Keperluan Keluarga ΓÇó 2 Hari</div>
                        </div>
                    </div>
                    <div class="mt-3.5 text-center">
                        <h3 class="text-xs font-bold text-white">Validasi Izin Cepat</h3>
                        <p class="text-[11px] text-emerald-100/75 mt-0.5">Persetujuan transparan &amp; tercatat</p>
                    </div>
                </div>

                {{-- Preview 3 --}}
                <div class="rounded-2xl bg-white/5 border border-white/15 p-4 flex flex-col justify-between">
                    <div class="rounded-xl bg-white p-3.5 text-slate-800 h-28 flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 text-[9px] font-bold">SCAN GERBANG</span>
                            <span class="text-[9px] font-bold text-emerald-600">VALID</span>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">Gerbang Utama Putra</div>
                            <div class="text-[10px] text-slate-500 mt-0.5">Tercatat masuk pukul 16:40 WIB</div>
                        </div>
                    </div>
                    <div class="mt-3.5 text-center">
                        <h3 class="text-xs font-bold text-white">Presensi QR Akurat</h3>
                        <p class="text-[11px] text-emerald-100/75 mt-0.5">Pantau arus keluar-masuk santri</p>
                    </div>
                </div>

                {{-- Preview 4 --}}
                <div class="rounded-2xl bg-white/5 border border-white/15 p-4 flex flex-col justify-between">
                    <div class="rounded-xl bg-white p-3.5 text-slate-800 h-28 flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 text-[9px] font-bold">KEDISIPLINAN</span>
                            <span class="text-[9px] text-slate-400">Rekap</span>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">Laporan Pembinaan</div>
                            <div class="text-[10px] text-slate-500 mt-0.5">Riwayat poin &amp; catatan musyrif</div>
                        </div>
                    </div>
                    <div class="mt-3.5 text-center">
                        <h3 class="text-xs font-bold text-white">Monitoring Disiplin</h3>
                        <p class="text-[11px] text-emerald-100/75 mt-0.5">Evaluasi perilaku santri terstruktur</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. DARI MANUAL KE MODERN (TIMELINE VERTIKAL) --}}
    <section id="alur" class="py-16 md:py-24 bg-gradient-to-b from-emerald-50/30 via-white to-amber-50/30">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-xl mx-auto space-y-3">
                <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-[#0D4A30] text-[11px] font-bold uppercase tracking-wider">
                    Alur Implementasi
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                    Dari Manual ke <span class="text-[#0D4A30]">Modern</span>
                </h2>
                <p class="text-sm text-slate-600">
                    Lima langkah praktis untuk mulai menggunakan SiSantri di lingkungan pesantren Anda.
                </p>
            </div>

            <div class="mt-12 relative">
                {{-- Garis Tengah Vertikal --}}
                <div class="hidden md:block absolute left-1/2 top-2 bottom-2 w-0.5 -translate-x-1/2 bg-emerald-900/20"></div>

                <div class="space-y-6 md:space-y-8">
                    {{-- Step 1 (Kiri) --}}
                    <div class="relative md:grid md:grid-cols-2 md:gap-10 items-center">
                        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
                            <div class="flex items-center gap-2.5 mb-2">
                                <span class="w-6 h-6 rounded-md bg-emerald-50 text-[#0D4A30] text-xs font-extrabold flex items-center justify-center">01</span>
                                <h3 class="text-sm font-bold text-slate-900">Pendaftaran Pesantren Online</h3>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Isi formulir registrasi lembaga beserta data penanggung jawab (PIC) dan akun admin utama pesantren.
                            </p>
                        </div>
                        <div class="hidden md:flex absolute left-1/2 -translate-x-1/2 w-3.5 h-3.5 rounded-full bg-[#0D4A30] ring-4 ring-white"></div>
                        <div class="hidden md:block"></div>
                    </div>

                    {{-- Step 2 (Kanan) --}}
                    <div class="relative md:grid md:grid-cols-2 md:gap-10 items-center">
                        <div class="hidden md:block"></div>
                        <div class="hidden md:flex absolute left-1/2 -translate-x-1/2 w-3.5 h-3.5 rounded-full bg-[#0D4A30] ring-4 ring-white"></div>
                        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
                            <div class="flex items-center gap-2.5 mb-2">
                                <span class="w-6 h-6 rounded-md bg-emerald-50 text-[#0D4A30] text-xs font-extrabold flex items-center justify-center">02</span>
                                <h3 class="text-sm font-bold text-slate-900">Verifikasi &amp; Aktivasi Trial 14 Hari</h3>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Administrator platform memverifikasi pengajuan dan mengirimkan notifikasi aktivasi masa uji coba 14 hari via email.
                            </p>
                        </div>
                    </div>

                    {{-- Step 3 (Kiri) --}}
                    <div class="relative md:grid md:grid-cols-2 md:gap-10 items-center">
                        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
                            <div class="flex items-center gap-2.5 mb-2">
                                <span class="w-6 h-6 rounded-md bg-emerald-50 text-[#0D4A30] text-xs font-extrabold flex items-center justify-center">03</span>
                                <h3 class="text-sm font-bold text-slate-900">Setup Data Santri &amp; Staf</h3>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Tambahkan data santri, struktur gedung asrama, dan buat akun untuk staf kesantrian maupun petugas keamanan.
                            </p>
                        </div>
                        <div class="hidden md:flex absolute left-1/2 -translate-x-1/2 w-3.5 h-3.5 rounded-full bg-[#0D4A30] ring-4 ring-white"></div>
                        <div class="hidden md:block"></div>
                    </div>

                    {{-- Step 4 (Kanan - Kuning Lembut) --}}
                    <div class="relative md:grid md:grid-cols-2 md:gap-10 items-center">
                        <div class="hidden md:block"></div>
                        <div class="hidden md:flex absolute left-1/2 -translate-x-1/2 w-3.5 h-3.5 rounded-full bg-amber-500 ring-4 ring-white"></div>
                        <div class="bg-amber-50/90 rounded-2xl border border-amber-200/80 p-5 shadow-2xs">
                            <div class="flex items-center gap-2.5 mb-2">
                                <span class="w-6 h-6 rounded-md bg-amber-200/70 text-amber-900 text-xs font-extrabold flex items-center justify-center">04</span>
                                <h3 class="text-sm font-bold text-slate-900">Operasional Digital &amp; Scan QR</h3>
                            </div>
                            <p class="text-xs text-slate-700 leading-relaxed">
                                Jalankan pencatatan izin keluar-masuk, pemindaian QR gerbang, dan pemantauan kedisiplinan santri setiap hari.
                            </p>
                        </div>
                    </div>

                    {{-- Step 5 (Kiri - Kuning Lembut) --}}
                    <div class="relative md:grid md:grid-cols-2 md:gap-10 items-center">
                        <div class="bg-amber-50/90 rounded-2xl border border-amber-200/80 p-5 shadow-2xs">
                            <div class="flex items-center gap-2.5 mb-2">
                                <span class="w-6 h-6 rounded-md bg-amber-200/70 text-amber-900 text-xs font-extrabold flex items-center justify-center">05</span>
                                <h3 class="text-sm font-bold text-slate-900">Perpanjangan Paket Berkelanjutan</h3>
                            </div>
                            <p class="text-xs text-slate-700 leading-relaxed">
                                Pilih paket bulanan, semester, atau tahunan dengan pelunasan otomatis untuk menjaga layanan tetap aktif tanpa henti.
                            </p>
                        </div>
                        <div class="hidden md:flex absolute left-1/2 -translate-x-1/2 w-3.5 h-3.5 rounded-full bg-amber-500 ring-4 ring-white"></div>
                        <div class="hidden md:block"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. FAQ ACCORDION --}}
    <section id="faq" class="py-16 md:py-24 bg-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-6">
            <div class="text-center space-y-3 mb-10">
                <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-[#0D4A30] text-[11px] font-bold uppercase tracking-wider">
                    Pertanyaan Umum
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">FAQ</h2>
                <p class="text-sm text-slate-600">
                    Informasi penting seputar pendaftaran, keamanan data, dan langganan SiSantri.
                </p>
            </div>

            <div class="space-y-3">
                <details class="group rounded-2xl bg-white border border-slate-200 px-6 py-4 open:border-emerald-300 transition" open>
                    <summary class="flex items-center justify-between cursor-pointer list-none text-sm font-bold text-slate-900">
                        <span>Bagaimana cara mendaftarkan pesantren baru di SiSantri?</span>
                        <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center text-xs group-open:rotate-45 transition-transform">+</span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Klik tombol <strong>Daftarkan Pesantren</strong> di bagian atas halaman, lengkapi profil pesantren serta kontak penanggung jawab, lalu kirim pengajuan. Setelah diverifikasi oleh admin platform, portal pesantren Anda langsung aktif dengan masa uji coba 14 hari.
                    </p>
                </details>

                <details class="group rounded-2xl bg-white border border-slate-200 px-6 py-4 open:border-emerald-300 transition">
                    <summary class="flex items-center justify-between cursor-pointer list-none text-sm font-bold text-slate-900">
                        <span>Apakah data santri antar pesantren terpisah dan aman?</span>
                        <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center text-xs group-open:rotate-45 transition-transform">+</span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Ya. Sistem dibangun dengan arsitektur multi-tenant yang memisahkan data setiap pesantren berdasarkan identitas lembaga (slug &amp; tenant context), sehingga pengurus satu pesantren tidak dapat mengakses data pesantren lain.
                    </p>
                </details>

                <details class="group rounded-2xl bg-white border border-slate-200 px-6 py-4 open:border-emerald-300 transition">
                    <summary class="flex items-center justify-between cursor-pointer list-none text-sm font-bold text-slate-900">
                        <span>Apa yang terjadi jika masa uji coba 14 hari atau langganan berakhir?</span>
                        <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center text-xs group-open:rotate-45 transition-transform">+</span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Data pesantren Anda tetap tersimpan aman. Akun Admin Pesantren akan diarahkan ke halaman Tagihan &amp; Langganan untuk memilih paket perpanjangan, sedangkan akses operasional staf akan otomatis terbuka kembali begitu pembayaran lunas.
                    </p>
                </details>

                <details class="group rounded-2xl bg-white border border-slate-200 px-6 py-4 open:border-emerald-300 transition">
                    <summary class="flex items-center justify-between cursor-pointer list-none text-sm font-bold text-slate-900">
                        <span>Metode pembayaran apa saja yang didukung untuk perpanjangan paket?</span>
                        <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center text-xs group-open:rotate-45 transition-transform">+</span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        SiSantri terintegrasi dengan payment gateway Xendit yang mendukung Virtual Account bank, QRIS, gerai ritel, dan dompet digital dengan konfirmasi status lunas secara otomatis.
                    </p>
                </details>

                <details class="group rounded-2xl bg-white border border-slate-200 px-6 py-4 open:border-emerald-300 transition">
                    <summary class="flex items-center justify-between cursor-pointer list-none text-sm font-bold text-slate-900">
                        <span>Apakah sistem dapat diintegrasikan dengan pemindai QR Code di gerbang?</span>
                        <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center text-xs group-open:rotate-45 transition-transform">+</span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Bisa. Setiap kartu dan surat izin santri dilengkapi identitas unik yang dapat dipindai oleh petugas keamanan untuk mencatat waktu keluar-masuk secara real-time.
                    </p>
                </details>
            </div>
        </div>
    </section>

    {{-- 8. CTA BANNER HIJAU GELAP --}}
    <section class="py-16 md:py-20 bg-[#0D4A30] text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center space-y-5">
            <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-emerald-100 text-[11px] font-bold uppercase tracking-wider">
                Mulai Transformasi Sekarang
            </span>
            <h2 class="text-2xl sm:text-4xl font-extrabold leading-tight">
                Siap Digitalisasi Administrasi <span class="text-lime-300">Pesantren?</span>
            </h2>
            <p class="text-xs sm:text-sm text-emerald-100/85 max-w-xl mx-auto leading-relaxed">
                Daftarkan pesantren Anda hari ini dan rasakan kemudahan pengelolaan santri, asrama, serta perizinan dalam satu platform terpadu.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <a href="{{ $registerUrl }}" class="px-6 py-3 rounded-xl bg-white text-[#0D4A30] text-xs sm:text-sm font-bold hover:bg-emerald-50 transition shadow-sm">
                    Daftarkan Pesantren
                </a>
                <a href="{{ $loginUrl }}" class="px-6 py-3 rounded-xl bg-emerald-500 text-white text-xs sm:text-sm font-bold hover:bg-emerald-400 transition shadow-sm">
                    Masuk ke Portal
                </a>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 pt-3 text-xs text-emerald-100/85">
                <span>Γ£ô Trial Gratis 14 Hari</span>
                <span>Γ£ô Aktivasi Cepat</span>
                <span>Γ£ô Pembayaran Otomatis</span>
                <span>Γ£ô Dukungan Teknis</span>
            </div>
        </div>
    </section>

    {{-- 9. HUBUNGI KAMI --}}
    <section id="kontak" class="py-16 md:py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-10">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                    <span class="text-[#0D4A30]">Hubungi</span> Kami
                </h2>
                <p class="text-sm text-slate-500 mt-2">
                    Tim kami siap membantu proses pendaftaran maupun konsultasi kebutuhan sistem pesantren Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-2xs">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#0D4A30] flex items-center justify-center mx-auto mb-3 font-bold text-sm">
                        WA
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">WhatsApp Layanan</h3>
                    <p class="text-xs text-slate-500 mt-1">Konsultasi cepat &amp; jadwal demo</p>
                    <p class="text-xs font-bold text-[#0D4A30] mt-2">+62 812-3456-7890</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-2xs">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center mx-auto mb-3 font-bold text-sm">
                        @
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Email Dukungan</h3>
                    <p class="text-xs text-slate-500 mt-1">Informasi kemitraan &amp; bantuan teknis</p>
                    <p class="text-xs font-bold text-[#0D4A30] mt-2">support@sisantri.id</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-2xs">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center mx-auto mb-3 font-bold text-sm">
                        Jam
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Jam Operasional</h3>
                    <p class="text-xs text-slate-500 mt-1">Senin ΓÇô Sabtu</p>
                    <p class="text-xs font-bold text-[#0D4A30] mt-2">08.00 ΓÇô 16.00 WIB</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 10. FOOTER GELAP --}}
    <footer class="bg-[#0B1320] text-slate-300 pt-14 pb-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-slate-800">
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-[#0D4A30] text-white font-extrabold flex items-center justify-center text-sm">
                            S
                        </div>
                        <span class="font-extrabold text-base text-white">SiSantri</span>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed max-w-sm">
                        Sistem Informasi Manajemen Pesantren Multi-Client berbasis web untuk digitalisasi data santri, asrama, perizinan keluar-masuk, dan kedisiplinan.
                    </p>
                </div>

                <div class="md:col-span-2 space-y-2.5">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white">Navigasi</h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li><a href="#beranda" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="#layanan" class="hover:text-white transition">Layanan</a></li>
                        <li><a href="#peran" class="hover:text-white transition">Peran Pengguna</a></li>
                        <li><a href="#alur" class="hover:text-white transition">Alur Sistem</a></li>
                        <li><a href="#faq" class="hover:text-white transition">FAQ</a></li>
                    </ul>
                </div>

                <div class="md:col-span-2 space-y-2.5">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white">Portal</h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li><a href="{{ $registerUrl }}" class="hover:text-white transition">Daftar Pesantren</a></li>
                        <li><a href="{{ $loginUrl }}" class="hover:text-white transition">Login Pengelola</a></li>
                    </ul>
                </div>

                <div class="md:col-span-3 space-y-2.5">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white">Kontak</h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li>support@sisantri.id</li>
                        <li>+62 812-3456-7890</li>
                        <li>Indonesia</li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-500">
                <span>&copy; {{ date('Y') }} SiSantri ΓÇö Sistem Informasi Manajemen Pesantren Multi-Client.</span>
                <span>Seluruh Hak Cipta Dilindungi.</span>
            </div>
        </div>
    </footer>

</body>
</html>
