@if (in_array(auth()->user()?->role, ['admin', 'admin_pesantren', 'client_admin', 'platform_admin', 'super_admin'], true))
    <x-layouts.admin :title="$title ?? 'Asrama & Kamtib'">
        {{ $slot }}
    </x-layouts.admin>
@else
    <x-layouts::app.sidebar :title="$title ?? null">
        <flux:main>
            {{ $slot }}
        </flux:main>
    </x-layouts::app.sidebar>
@endif