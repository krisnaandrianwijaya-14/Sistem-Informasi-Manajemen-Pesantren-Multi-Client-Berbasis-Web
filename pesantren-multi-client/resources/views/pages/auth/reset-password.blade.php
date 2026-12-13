<x-layouts::auth :title="'Atur Sandi Baru'">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="'Atur Sandi Baru'" :description="'Buat kata sandi baru untuk akun Anda'" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-6">
            @csrf
            <!-- Token -->
            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <!-- Email Address -->
            <flux:input
                name="email"
                value="{{ request('email') }}"
                :label="__('Email')"
                type="email"
                required
                autocomplete="email"
            />

            <!-- Password -->
            <flux:input
                name="password"
                :label="'Sandi Baru'"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="'Sandi Baru'"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="'Ulangi Sandi Baru'"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="'Ulangi Sandi Baru'"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="reset-password-button">
                    Simpan Password
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts::auth>
