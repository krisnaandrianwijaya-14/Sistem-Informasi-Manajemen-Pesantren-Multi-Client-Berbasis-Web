<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-emerald-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>Dashboard</flux:sidebar.item>
                @foreach ([
                    ['dormitory.admin.rooms', 'building-office', 'Asrama & Kamar', ['wali_asrama']],
                    ['dormitory.wali-asrama.assignments', 'users', 'Penempatan Santri', ['wali_asrama']],
                    ['dormitory.wali-asrama.attendance', 'clipboard-document-check', 'Absensi Asrama', ['wali_asrama']],
                    ['dormitory.admin.cards', 'identification', 'Kartu Santri', ['wali_asrama']],
                    ['dormitory.kamtib.leaves', 'document-text', match (auth()->user()->role) { 'pengasuh' => 'Persetujuan Izin', 'kamtib' => 'Perizinan', default => 'Pengajuan Izin' }, ['wali_asrama', 'pengasuh', 'kamtib']],
                    [auth()->user()->role === 'kasir' ? 'dormitory.kasir-kantin.pos' : 'dormitory.kamtib.scanner', 'qr-code', match (auth()->user()->role) { 'kamtib' => 'Scan Izin Keluar/Masuk', 'kasir' => 'Scan Kasir Kantin', default => 'Scan QR' }, ['kamtib', 'kasir']],
                    ['dormitory.wali-santri.wallets', 'wallet', 'Verifikasi Top-up', []],
                    ['dormitory.wali-santri.wallet', 'wallet', 'Dompet Santri', ['wali_santri']],
                    ['dormitory.wali-santri.parent-leaves', 'document-text', 'Izin Santri', ['wali_santri']],
                ] as [$routeName, $icon, $label, $roles])
                    @if (in_array(auth()->user()->role, ['admin', 'admin_pesantren', 'client_admin', ...$roles]))
                        <flux:sidebar.item :icon="$icon" :href="route($routeName)" :current="request()->routeIs($routeName)" wire:navigate>{{ $label }}</flux:sidebar.item>
                    @endif
                @endforeach
            </flux:sidebar.nav>

            <flux:spacer />

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
