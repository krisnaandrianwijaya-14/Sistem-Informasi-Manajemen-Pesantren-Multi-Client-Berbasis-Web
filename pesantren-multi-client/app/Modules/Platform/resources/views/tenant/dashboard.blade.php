@php
    use App\Models\Role;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;

    /** @var \App\Models\User $currentUser */
    $currentUser = Auth::user();
    $totalStafTenant = $client->users()->count();

    $totalSantri = 0;
    if (Schema::hasTable('students')) {
        if (Schema::hasColumn('students', 'client_id')) {
            $totalSantri = DB::table('students')->where('client_id', $client->id)->count();
        } elseif (Schema::hasColumn('students', 'tenant_id')) {
            $totalSantri = DB::table('students')->where('tenant_id', $client->id)->count();
        }
    }
@endphp

<x-platform::layouts.tenant :client="$client" :role="$role" title="Dashboard Utama">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h3 class="text-xl font-bold text-zinc-900">Selamat datang, {{ $currentUser->name }}</h3>
            <p class="text-sm text-zinc-500">
                Panel operasional <span class="font-medium text-zinc-700">{{ Role::labels()[$role] ?? $role }}</span> untuk {{ $client->name }}.
            </p>
        </div>
    </div>

    @if(in_array($role, [Role::ADMIN_PESANTREN, 'client_admin', 'admin'], true))
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-xl border border-zinc-200">
                <p class="text-xs font-medium text-zinc-500">Total Staf & Pengurus</p>
                <p class="text-2xl font-bold text-zinc-900 mt-1">{{ $totalStafTenant }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-zinc-200">
                <p class="text-xs font-medium text-zinc-500">Total Santri Aktif</p>
                <p class="text-2xl font-bold text-zinc-900 mt-1">{{ $totalSantri }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-zinc-200">
                <p class="text-xs font-medium text-zinc-500">Izin Keluar Aktif</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">0</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-zinc-200">
                <p class="text-xs font-medium text-zinc-500">Tagihan Belum Lunas</p>
                <p class="text-2xl font-bold text-red-600 mt-1">0</p>
            </div>
        </div>
    @elseif($role === Role::WALI_ASRAMA)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-xl border border-zinc-200">
                <p class="text-xs font-medium text-zinc-500">Total Santri Binaan</p>
                <p class="text-2xl font-bold text-zinc-900 mt-1">{{ $totalSantri }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-zinc-200">
                <p class="text-xs font-medium text-zinc-500">Pengajuan Izin Menunggu</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">0</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-zinc-200">
                <p class="text-xs font-medium text-zinc-500">Status Hunian Asrama</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">Aktif</p>
            </div>
        </div>
    @elseif($role === Role::KAMTIB)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-xl border border-zinc-200">
                <p class="text-xs font-medium text-zinc-500">Santri Sedang Izin Keluar</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">0</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-zinc-200">
                <p class="text-xs font-medium text-zinc-500">Catatan Pelanggaran Izin</p>
                <p class="text-2xl font-bold text-red-600 mt-1">0</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-zinc-200">
                <p class="text-xs font-medium text-zinc-500">Log Gerbang Hari Ini</p>
                <p class="text-2xl font-bold text-zinc-900 mt-1">0</p>
            </div>
        </div>
    @elseif($role === Role::KASIR)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-xl border border-zinc-200">
                <p class="text-xs font-medium text-zinc-500">Tagihan Menunggu Pembayaran</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">0</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-zinc-200">
                <p class="text-xs font-medium text-zinc-500">Pembayaran Lunas Hari Ini</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">Rp 0</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-zinc-200">
                <p class="text-xs font-medium text-zinc-500">Total Santri Terdaftar</p>
                <p class="text-2xl font-bold text-zinc-900 mt-1">{{ $totalSantri }}</p>
            </div>
        </div>
    @else
        <div class="bg-white p-6 rounded-xl border border-zinc-200">
            <p class="text-sm text-zinc-600">
                Akun Anda terhubung ke {{ $client->name }}, namun belum memiliki konfigurasi panel khusus untuk role saat ini.
            </p>
        </div>
    @endif
</x-platform::layouts.tenant>
