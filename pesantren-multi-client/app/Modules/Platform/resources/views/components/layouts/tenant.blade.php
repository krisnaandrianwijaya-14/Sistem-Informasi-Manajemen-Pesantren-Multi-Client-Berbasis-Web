@php
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
@endphp
@if (in_array(auth()->user()?->role, ['admin', 'client_admin', 'platform_admin', 'super_admin'], true))
    <x-layouts.admin :title="$title ?? 'Tagihan & Langganan'">
        {{ $slot }}
    </x-layouts.admin>
@else
@props(['client', 'role' => null, 'title' => 'Dashboard Pesantren'])

@php

    /** @var \App\Models\User|null $currentUser */
    $currentUser = Auth::user();
    $activeRole = $role ?? $currentUser?->roleForClient($client) ?? $currentUser?->role;
    $roleLabels = Role::labels();
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - {{ $client->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-zinc-50 text-zinc-900 antialiased">
    <div class="min-h-screen flex">
        {{-- Sidebar --}}
        <aside class="w-64 bg-white border-r border-zinc-200 flex flex-col justify-between shrink-0">
            <div>
                <div class="h-16 px-6 flex items-center border-b border-zinc-200">
                    <div class="min-w-0">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-emerald-600 block">
                            Portal Pesantren
                        </span>
                        <h1 class="text-sm font-bold text-zinc-900 truncate" title="{{ $client->name }}">
                            {{ $client->name }}
                        </h1>
                    </div>
                </div>

                <nav class="p-4 space-y-1 text-sm">
                    <a href="{{ url("/{$client->slug}/dashboard") }}"
                       class="flex items-center px-3 py-2 rounded-lg font-medium {{ request()->is('*/dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-zinc-600 hover:bg-zinc-100' }}">
                        Dashboard
                    </a>

                    @if($activeRole === Role::ADMIN_PESANTREN)
                        <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-zinc-400">
                            Administrasi Pusat
                        </div>
                        <a href="#" class="block px-3 py-2 rounded-lg text-zinc-600 hover:bg-zinc-100">Data Santri</a>
                        <a href="#" class="block px-3 py-2 rounded-lg text-zinc-600 hover:bg-zinc-100">Akademik & Jadwal</a>
                        <a href="#" class="block px-3 py-2 rounded-lg text-zinc-600 hover:bg-zinc-100">Manajemen Staf</a>
                    @endif

                    @if(in_array($activeRole, [Role::ADMIN_PESANTREN, Role::WALI_ASRAMA], true))
                        <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-zinc-400">
                            Kesantrian & Asrama
                        </div>
                        <a href="#" class="block px-3 py-2 rounded-lg text-zinc-600 hover:bg-zinc-100">Gedung & Kamar</a>
                        <a href="#" class="block px-3 py-2 rounded-lg text-zinc-600 hover:bg-zinc-100">Penempatan Santri</a>
                    @endif

                    @if(in_array($activeRole, [Role::ADMIN_PESANTREN, Role::WALI_ASRAMA, Role::KAMTIB], true))
                        <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-zinc-400">
                            Keamanan & Perizinan
                        </div>
                        <a href="#" class="block px-3 py-2 rounded-lg text-zinc-600 hover:bg-zinc-100">Perizinan Keluar</a>
                        <a href="#" class="block px-3 py-2 rounded-lg text-zinc-600 hover:bg-zinc-100">Presensi Gerbang</a>
                        <a href="#" class="block px-3 py-2 rounded-lg text-zinc-600 hover:bg-zinc-100">Catatan Pelanggaran</a>
                    @endif

                    @if(in_array($activeRole, [Role::ADMIN_PESANTREN, Role::KASIR], true))
                        <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-zinc-400">
                            Keuangan & Kasir
                        </div>
                        <a href="#" class="block px-3 py-2 rounded-lg text-zinc-600 hover:bg-zinc-100">Tagihan SPP</a>
                        <a href="#" class="block px-3 py-2 rounded-lg text-zinc-600 hover:bg-zinc-100">Transaksi Pembayaran</a>
                    @endif
                </nav>
            </div>

            <div class="p-4 border-t border-zinc-200">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50 rounded-lg transition">
                        Keluar Sistem
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex-1 flex flex-col justify-between min-w-0">
            <div>
                {{-- Navbar --}}
                <header class="h-16 bg-white border-b border-zinc-200 px-8 flex items-center justify-between">
                    <h2 class="text-base font-semibold text-zinc-800">{{ $title }}</h2>

                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">
                            {{ $roleLabels[$activeRole] ?? ucfirst((string) $activeRole) }}
                        </span>
                        <span class="text-sm text-zinc-600">{{ $currentUser?->name }}</span>
                    </div>
                </header>

                {{-- Main Content --}}
                <main class="p-8">
                    {{ $slot }}
                </main>
            </div>

            {{-- Footer --}}
            <footer class="bg-white border-t border-zinc-200 px-8 py-4 text-xs text-zinc-500 flex items-center justify-between">
                <span>&copy; {{ date('Y') }} {{ $client->name }} &mdash; SiSantri Multi-Client</span>
                <span>Tenant Aktif: <strong class="font-medium text-zinc-700">{{ $client->slug }}</strong></span>
            </footer>
        </div>
    </div>

    @livewireScripts
</body>
</html>

@endif