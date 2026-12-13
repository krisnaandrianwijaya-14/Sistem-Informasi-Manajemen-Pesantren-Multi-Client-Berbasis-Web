<x-layouts::auth :title="'Lupa Password?'">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="'Lupa Password?'" :description="'Masukkan email untuk menerima tautan pemulihan'" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="'Email Terdaftar'"
                type="email"
                required
                autofocus
                placeholder="email@example.com"
            />

            <flux:button variant="primary" type="submit" class="w-full" data-test="email-password-reset-link-button">
                Kirim Instruksi
            </flux:button>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-400">
            <span>Kembali ke</span>
            <flux:link :href="route('login')" wire:navigate>halaman login</flux:link>
        </div>
    </div>
</x-layouts::auth>
