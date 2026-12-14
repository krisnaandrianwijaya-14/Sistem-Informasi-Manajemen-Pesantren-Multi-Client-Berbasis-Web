@php
    use App\Concerns\ScopedToClient;
    use App\Models\DormAttendance;
    use App\Models\Dormitory;
    use App\Models\LeaveAction;
    use App\Models\LeaveRequest;
    use App\Models\Room;
    use App\Models\RoomAssignment;
    use App\Models\StudentCard;
    use App\Models\Wallet;
    use App\Models\WalletTransaction;
    use App\Models\CanteenStock;

    $user = auth()->user();
    $role = (string) $user->role;
    $tenantId = ScopedToClient::currentClientId();
    $isParent = $role === 'wali_santri';
    $isCashier = $role === 'kasir';
    $isGateOfficer = $role === 'kamtib';
    $activeDormitory = Dormitory::where('client_id', $tenantId)
        ->where('is_active', true)
        ->orderBy('id')
        ->first();
    $tenantName = $activeDormitory?->name ?: 'Pondok belum diberi nama';

    $roleLabels = [
        'admin' => 'Administrator',
        'wali_asrama' => 'Wali Asrama',
        'pengasuh' => 'Pengasuh',
        'kamtib' => 'Kamtib',
        'kasir' => 'Kasir',
        'wali_santri' => 'Wali Santri',
    ];
    $roleLabel = $roleLabels[$role] ?? ucfirst(str_replace('_', ' ', $role));

    $quickActions = match ($role) {
        'admin' => [
            ['Kelola Kamar & Kartu QR', 'dormitory.admin.rooms', 'emerald'],
            ['Kelola Dompet Santri', 'dormitory.wali-santri.wallets', 'slate'],
        ],
        'wali_asrama' => [
            ['Input Absensi Kamar', 'dormitory.wali-asrama.attendance', 'emerald'],
            ['Kelola Penempatan', 'dormitory.wali-asrama.assignments', 'slate'],
        ],
        'pengasuh' => [
            ['Tinjau Pengajuan Izin', 'dormitory.kamtib.leaves', 'emerald'],
        ],
        'kamtib' => [
            ['Buka Scanner Gerbang', 'dormitory.kamtib.scanner', 'emerald'],
            ['Kelola Izin Santri', 'dormitory.kamtib.leaves', 'slate'],
        ],
        'kasir' => [
            ['Buka POS Kantin', 'dormitory.kasir-kantin.pos', 'emerald'],
        ],
        'wali_santri' => [
            ['Top-Up Saldo & Ajukan Izin', 'dormitory.wali-santri.wallet', 'emerald'],
            ['Ajukan Izin Keluar', 'dormitory.wali-santri.parent-leaves', 'slate'],
        ],
        default => [],
    };

    $children = collect();
    $activities = collect();
    $leaves = collect();

    if ($isParent) {
        $wallets = Wallet::where('tenant_id', $tenantId)
            ->where('client_id', $tenantId)
            ->where('guardian_user_id', $user->id)
            ->get();

        $children = $wallets->map(function (Wallet $wallet) use ($tenantId) {
            $card = StudentCard::where('client_id', $tenantId)
                ->where('student_id', $wallet->student_id)
                ->latest('id')
                ->first();
            $assignment = RoomAssignment::where('client_id', $tenantId)
                ->where('student_id', $wallet->student_id)
                ->where('status', RoomAssignment::STATUS_ACTIVE)
                ->with('room.dormitory')
                ->latest('id')
                ->first();
            $attendance = DormAttendance::where('tenant_id', $tenantId)
                ->where('client_id', $tenantId)
                ->where('student_id', $wallet->student_id)
                ->latest('date')
                ->latest('id')
                ->first();
            $leave = LeaveRequest::where('tenant_id', $tenantId)
                ->where('client_id', $tenantId)
                ->where('student_id', $wallet->student_id)
                ->latest('id')
                ->first();

            return compact('wallet', 'card', 'assignment', 'attendance', 'leave');
        });

        $totalBalance = (int) $wallets->sum('balance');
        $totalDailyLimit = (int) $wallets->sum('daily_limit');
        $todaySpend = (int) WalletTransaction::where('tenant_id', $tenantId)
            ->where('client_id', $tenantId)
            ->whereIn('wallet_id', $wallets->pluck('id'))
            ->where('type', 'purchase')
            ->where('status', 'completed')
            ->whereDate('created_at', today())
            ->sum('amount');
        $spendProgress = $totalDailyLimit > 0
            ? min(100, (int) round(($todaySpend / $totalDailyLimit) * 100))
            : ($todaySpend > 0 ? 100 : 0);

        $latestAttendance = $children->pluck('attendance')->filter()
            ->sortByDesc(fn (DormAttendance $item) => $item->date?->timestamp ?: 0)
            ->first();
        $latestLeave = $children->pluck('leave')->filter()->sortByDesc('id')->first();

        $stats = [
            ['Sisa Saldo Dompet', 'Rp '.number_format($totalBalance, 0, ',', '.'), $wallets->count().' dompet santri terhubung', null, 'emerald'],
            ['Pemakaian Jajan Hari Ini', 'Rp '.number_format($todaySpend, 0, ',', '.'), $totalDailyLimit > 0 ? 'Limit gabungan Rp '.number_format($totalDailyLimit, 0, ',', '.') : 'Belum ada limit harian', $spendProgress, 'amber'],
            ['Status Kehadiran Kamar Terakhir', $latestAttendance ? match ($latestAttendance->status) {
                'present' => 'Hadir',
                'late' => 'Terlambat',
                'absent' => 'Alpa',
                'permission' => 'Izin',
                'sick' => 'Sakit',
                default => ucfirst($latestAttendance->status),
            } : 'Belum ada data', $latestAttendance?->date?->format('d/m/Y') ?: 'Belum ada absensi', null, 'blue'],
            ['Status Izin Terakhir', $latestLeave?->statusLabel() ?: 'Belum ada izin', $latestLeave?->destination ?: 'Belum ada pengajuan', null, 'violet'],
        ];

        $leaves = LeaveRequest::where('tenant_id', $tenantId)
            ->where('client_id', $tenantId)
            ->where('guardian_user_id', $user->id)
            ->latest('id')
            ->take(5)
            ->get();

        $activities = WalletTransaction::where('tenant_id', $tenantId)
            ->where('client_id', $tenantId)
            ->whereIn('wallet_id', $wallets->pluck('id'))
            ->latest('id')
            ->take(8)
            ->get()
            ->map(fn (WalletTransaction $tx) => [
                'kind' => $tx->type === 'purchase' ? 'kantin' : 'dompet',
                'title' => $tx->type === 'purchase' ? 'Transaksi kantin' : ucfirst($tx->type),
                'description' => $tx->description ?: $tx->reference ?: 'Riwayat dompet',
                'amount' => $tx->amount,
                'created_at' => $tx->created_at,
            ]);
    } elseif ($isCashier) {
        $canteenToday = WalletTransaction::where('tenant_id', $tenantId)
            ->where('client_id', $tenantId)
            ->where('type', 'purchase')
            ->where('status', 'completed')
            ->whereDate('created_at', today());
        $canteenRevenue = (int) (clone $canteenToday)->sum('amount');
        $canteenTransactions = (clone $canteenToday)->count();
        $qrRevenue = (int) (clone $canteenToday)
            ->whereIn('payment_method', ['qr', 'qr_wallet'])
            ->sum('amount');
        $cashRevenue = (int) (clone $canteenToday)
            ->where('payment_method', 'cash')
            ->sum('amount');
        $servedItems = (clone $canteenToday)->count();
        $canteenTarget = 1000000;
        $canteenTargetProgress = min(100, (int) round(($canteenRevenue / $canteenTarget) * 100));

        $stats = [
            ['Progres Penjualan Hari Ini', 'Rp '.number_format($canteenRevenue, 0, ',', '.'), 'Target harian Rp '.number_format($canteenTarget, 0, ',', '.'), $canteenTargetProgress, 'emerald'],
            ['Jumlah Transaksi Hari Ini', number_format($canteenTransactions, 0, ',', '.'), 'Transaksi debit berhasil', null, 'blue'],
            ['Item / Porsi Terjual Hari Ini', number_format($servedItems, 0, ',', '.'), 'Gabungan QR dan tunai', null, 'amber'],
            ['Rincian Metode Bayar', 'QR Santri: Rp '.number_format($qrRevenue, 0, ',', '.').' | Tunai Fisik: Rp '.number_format($cashRevenue, 0, ',', '.'), 'Omzet menurut metode pembayaran', null, 'violet'],
        ];

        $canteenTransactionsList = (clone $canteenToday)
            ->with('wallet')
            ->latest('id')
            ->take(8)
            ->get();

        $stockDefaults = [
            ['Paket Makan & Lauk', 'Paket Makan & Lauk', 120],
            ['Snack & Minuman Dingin', 'Snack & Minuman Dingin', 150],
            ['Perlengkapan & ATK', 'Perlengkapan & ATK', 80],
        ];
        $canteenStockItems = collect();
        foreach ($stockDefaults as [$category, $name, $initialStock]) {
            $stock = CanteenStock::withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenantId, 'category' => $category],
                ['name' => $name, 'initial_stock' => $initialStock, 'stock' => $initialStock]
            );
            $soldToday = (clone $canteenToday)
                ->where(function ($query) use ($category) {
                    if ($category === 'Paket Makan & Lauk') {
                        $query->where('description', 'like', '%Makan%')->orWhere('description', 'like', '%Lauk%');
                    } elseif ($category === 'Snack & Minuman Dingin') {
                        $query->where('description', 'like', '%Snack%')->orWhere('description', 'like', '%Minuman%');
                    } else {
                        $query->where('description', 'like', '%ATK%')->orWhere('description', 'like', '%Perlengkapan%');
                    }
                })
                ->count();
            $progress = $stock->initial_stock > 0
                ? min(100, (int) round(($soldToday / $stock->initial_stock) * 100))
                : 0;
            $canteenStockItems->push([
                'name' => $stock->name,
                'remaining' => (int) $stock->stock,
                'sold' => $soldToday,
                'progress' => $progress,
                'status' => (int) $stock->stock <= 10 ? 'Menipis' : 'Tersedia',
            ]);
        }

        $leaves = collect();
        $activities = collect();
    } elseif ($isGateOfficer) {
        $readyToExit = LeaveRequest::where('tenant_id', $tenantId)
            ->where('client_id', $tenantId)
            ->where('status', LeaveRequest::STATUS_APPROVED)
            ->count();
        $currentlyOutside = LeaveRequest::where('tenant_id', $tenantId)
            ->where('client_id', $tenantId)
            ->where('status', LeaveRequest::STATUS_VALIDATED_KAMTIB)
            ->count();
        $returnedToday = LeaveRequest::where('tenant_id', $tenantId)
            ->where('client_id', $tenantId)
            ->where('status', LeaveRequest::STATUS_RETURNED)
            ->whereDate('returned_at', today())
            ->count();
        $overdueOutside = LeaveRequest::where('tenant_id', $tenantId)
            ->where('client_id', $tenantId)
            ->where('status', LeaveRequest::STATUS_VALIDATED_KAMTIB)
            ->whereNotNull('end_at')
            ->where('end_at', '<', now())
            ->count();

        $stats = [
            ['Siap Keluar (Disetujui)', number_format($readyToExit, 0, ',', '.'), 'Izin berstatus disetujui', null, 'emerald'],
            ['Sedang Keluar Sementara', number_format($currentlyOutside, 0, ',', '.'), 'Sudah divalidasi keluar', null, 'amber'],
            ['Kembali Hari Ini', number_format($returnedToday, 0, ',', '.'), 'Tercatat kembali ke pondok', null, 'blue'],
            ['Melewati Batas Kembali', number_format($overdueOutside, 0, ',', '.'), 'Belum kembali melewati jadwal', null, 'violet'],
        ];

        $outsideLeaves = LeaveRequest::where('tenant_id', $tenantId)
            ->where('client_id', $tenantId)
            ->where('status', LeaveRequest::STATUS_VALIDATED_KAMTIB)
            ->orderBy('validated_at')
            ->take(8)
            ->get();
        $gateLogs = LeaveAction::where('tenant_id', $tenantId)
            ->where('client_id', $tenantId)
            ->whereIn('action', ['validated_kamtib', 'returned'])
            ->latest('created_at')
            ->take(8)
            ->get();

        $leaves = collect();
        $activities = collect();
    } else {
        $rooms = Room::where('client_id', $tenantId)->get();
        $totalCapacity = (int) $rooms->sum('capacity');
        $occupied = RoomAssignment::where('client_id', $tenantId)
            ->where('status', RoomAssignment::STATUS_ACTIVE)
            ->count();
        $occupancyProgress = $totalCapacity > 0
            ? min(100, (int) round(($occupied / $totalCapacity) * 100))
            : 0;

        $attendanceToday = DormAttendance::where('tenant_id', $tenantId)
            ->where('client_id', $tenantId)
            ->whereDate('date', today())
            ->get();
        $presentToday = $attendanceToday->whereIn('status', ['present', 'late'])->unique('student_id')->count();
        $attendanceDenominator = $occupied > 0 ? $occupied : $attendanceToday->unique('student_id')->count();
        $attendanceProgress = $attendanceDenominator > 0
            ? min(100, (int) round(($presentToday / $attendanceDenominator) * 100))
            : 0;

        $waitingLeaves = LeaveRequest::where('tenant_id', $tenantId)
            ->where('client_id', $tenantId)
            ->whereIn('status', [LeaveRequest::STATUS_SUBMITTED, LeaveRequest::STATUS_REVIEWED])
            ->count();
        $checkedOut = LeaveRequest::where('tenant_id', $tenantId)
            ->where('client_id', $tenantId)
            ->where('status', LeaveRequest::STATUS_VALIDATED_KAMTIB)
            ->count();

        $stats = [
            ['Okupansi Kamar Asrama', $occupied.' / '.$totalCapacity, $occupied.' tempat tidur terisi', $occupancyProgress, 'emerald'],
            ['Absensi Kamar Hari Ini', $presentToday.' santri', $attendanceDenominator.' santri dijadikan acuan', $attendanceProgress, 'blue'],
            ['Izin & Santri di Luar', $waitingLeaves.' menunggu', $checkedOut.' sedang keluar', null, 'amber'],
            ['Santri Aktif Terdaftar', number_format($occupied, 0, ',', '.'), 'Penempatan kamar aktif', null, 'violet'],
        ];

        $leaves = LeaveRequest::where('tenant_id', $tenantId)
            ->where('client_id', $tenantId)
            ->latest('id')
            ->take(5)
            ->get();

        $leaveActivity = LeaveRequest::where('tenant_id', $tenantId)
            ->where('client_id', $tenantId)
            ->whereIn('status', [LeaveRequest::STATUS_VALIDATED_KAMTIB, LeaveRequest::STATUS_RETURNED])
            ->latest('updated_at')
            ->take(5)
            ->get()
            ->map(fn (LeaveRequest $leave) => [
                'kind' => $leave->status === LeaveRequest::STATUS_RETURNED ? 'masuk' : 'keluar',
                'title' => $leave->status === LeaveRequest::STATUS_RETURNED ? 'Santri kembali ke pondok' : 'Santri keluar gerbang',
                'description' => $leave->displayStudentName(),
                'amount' => null,
                'created_at' => $leave->updated_at,
            ]);

        $activities = $leaveActivity
            ->sortByDesc(fn ($item) => $item['created_at']?->timestamp ?: 0)
            ->take(8)
            ->values();
    }

    $roomByStudent = collect();
    if ($leaves->isNotEmpty()) {
        $roomByStudent = RoomAssignment::where('client_id', $tenantId)
            ->whereIn('student_id', $leaves->pluck('student_id')->filter())
            ->where('status', RoomAssignment::STATUS_ACTIVE)
            ->with('room')
            ->get()
            ->keyBy('student_id');
    }
@endphp

<x-layouts::app title="Dashboard">
    <div class="flex min-w-0 flex-col gap-5">
        <header class="rounded-xl border-l-4 border-emerald-700 bg-white px-4 py-5 shadow-sm sm:px-6 dark:border-emerald-400 dark:bg-zinc-900">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div class="min-w-0">
                    <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ $tenantName }}</p>
                    <h1 class="mt-1 text-xl font-bold text-slate-950 sm:text-2xl dark:text-white">Selamat datang, {{ $user->name }}</h1>
                    <div class="mt-2 flex flex-wrap items-center gap-2 text-sm">
                        <span class="rounded-md border border-emerald-200 bg-emerald-50 px-2.5 py-1 font-semibold text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-200">{{ $roleLabel }}</span>
                        <span class="text-zinc-500 dark:text-zinc-400">{{ now()->translatedFormat('l, d F Y') }}</span>
                    </div>
                </div>
                @if ($quickActions)
                    <nav class="flex flex-wrap gap-2" aria-label="Pintasan cepat">
                        @foreach ($quickActions as [$label, $routeName, $tone])
                            @if (\Illuminate\Support\Facades\Route::has($routeName))
                                <a href="{{ route($routeName) }}"
                                   class="min-h-11 inline-flex items-center justify-center rounded-lg px-3.5 py-2.5 text-sm font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 {{ $tone === 'emerald' ? 'bg-emerald-800 text-white hover:bg-emerald-900 active:bg-emerald-950' : 'border border-slate-300 bg-white text-slate-800 hover:bg-slate-50 active:bg-slate-100 dark:border-zinc-600 dark:bg-zinc-900 dark:text-zinc-100 dark:hover:bg-zinc-800' }}">
                                    {{ $label }}
                                </a>
                            @endif
                        @endforeach
                    </nav>
                @endif
            </div>
        </header>

        <section aria-labelledby="ringkasan-operasional">
            <div class="mb-3 flex items-center justify-between gap-3">
                <flux:heading id="ringkasan-operasional">{{ $isParent ? 'Ringkasan Anak' : ($isCashier ? 'Ringkasan Operasional Kantin' : ($isGateOfficer ? 'Ringkasan Operasional Gerbang Hari Ini' : 'Ringkasan Operasional')) }}</flux:heading>
                <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Data terkini</span>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($stats as [$label, $value, $detail, $progress, $tone])
                    @php
                        $borderTone = match ($tone) {
                            'emerald' => 'border-t-emerald-700',
                            'blue' => 'border-t-blue-700',
                            'amber' => 'border-t-amber-600',
                            'violet' => 'border-t-violet-700',
                            default => 'border-t-slate-700',
                        };
                        $progressTone = match ($tone) {
                            'emerald' => 'bg-emerald-700',
                            'blue' => 'bg-blue-700',
                            'amber' => 'bg-amber-600',
                            'violet' => 'bg-violet-700',
                            default => 'bg-slate-700',
                        };
                    @endphp
                    <article class="min-w-0 rounded-xl border border-zinc-200 border-t-4 bg-white p-4 {{ $borderTone }} dark:border-zinc-700 dark:bg-zinc-900">
                        <p class="text-sm font-medium text-zinc-600 dark:text-zinc-300">{{ $label }}</p>
                        <p class="mt-2 break-words text-2xl font-bold text-slate-950 dark:text-white">{{ $value }}</p>
                        <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ $detail }}</p>
                        @if (! is_null($progress))
                            <div class="mt-4">
                                <div class="mb-1 flex justify-between text-xs text-zinc-500 dark:text-zinc-400">
                                    <span>Progress</span>
                                    <span>{{ $progress }}%</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $progress }}" aria-label="{{ $label }}">
                                    <div class="h-full {{ $progressTone }}" style="width: {{ $progress }}%"></div>
                                </div>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>

        @if ($isParent)
            <section aria-labelledby="ringkasan-anak-detail">
                <flux:heading id="ringkasan-anak-detail" class="mb-3">Kondisi Santri</flux:heading>
                <div class="grid gap-3">
                    @forelse ($children as $child)
                        @php
                            $wallet = $child['wallet'];
                            $card = $child['card'];
                            $assignment = $child['assignment'];
                            $attendance = $child['attendance'];
                            $leave = $child['leave'];
                        @endphp
                        <article class="grid gap-4 rounded-xl border border-zinc-200 bg-white p-4 md:grid-cols-3 dark:border-zinc-700 dark:bg-zinc-900">
                            <div>
                                <h2 class="text-sm font-bold text-slate-950 dark:text-white">{{ $wallet->displayStudentName() }}</h2>
                                <dl class="mt-3 space-y-2 text-sm">
                                    <div class="flex justify-between gap-3"><dt class="text-zinc-500">NIS</dt><dd class="font-medium">{{ $wallet->student_nis_snapshot ?: $card?->student_nis_snapshot ?: '-' }}</dd></div>
                                    <div class="flex justify-between gap-3"><dt class="text-zinc-500">Kartu QR</dt><dd class="font-medium">{{ $card?->isUsable() ? 'Aktif' : ($card ? 'Tidak aktif' : 'Belum terdaftar') }}</dd></div>
                                </dl>
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase text-zinc-500">Penempatan Kamar</p>
                                @if ($assignment)
                                    <p class="mt-2 text-sm font-semibold text-slate-900 dark:text-zinc-100">{{ $assignment->room?->dormitory?->name ?: '-' }} / Kamar {{ $assignment->room?->number ?: '-' }}</p>
                                @else
                                    <p class="mt-2 text-sm text-zinc-500">Belum ada penempatan aktif.</p>
                                @endif
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase text-zinc-500">Kondisi Terakhir</p>
                                <p class="mt-2 text-sm text-slate-900 dark:text-zinc-100">
                                    {{ $attendance ? match ($attendance->status) { 'present' => 'Hadir', 'late' => 'Terlambat', 'absent' => 'Alpa', 'permission' => 'Izin', 'sick' => 'Sakit', default => ucfirst($attendance->status) } : 'Belum ada absensi' }}
                                    @if ($attendance?->date) pada {{ $attendance->date->format('d/m/Y') }} @endif
                                </p>
                                <p class="mt-1 text-xs text-zinc-500">{{ $leave?->statusLabel() ?: 'Belum ada pengajuan izin' }}</p>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-xl border border-dashed border-zinc-300 bg-zinc-50 p-6 text-center dark:border-zinc-700 dark:bg-zinc-900">
                            <p class="font-semibold text-slate-900 dark:text-white">Belum ada santri tertaut</p>
                            <p class="mt-1 text-sm text-zinc-500">Hubungkan dompet atau akun wali agar ringkasan anak tersedia.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        @endif

        @if ($isCashier)
            <div class="grid min-w-0 gap-4 xl:grid-cols-2">
                <section class="min-w-0 overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900" aria-labelledby="riwayat-kantin">
                    <div class="flex items-center justify-between border-b border-zinc-100 px-4 py-4 dark:border-zinc-800">
                        <flux:heading id="riwayat-kantin">Riwayat Transaksi Kantin Terbaru Hari Ini</flux:heading>
                        @if (Route::has('dormitory.kasir-kantin.pos'))
                            <a class="min-h-11 inline-flex items-center rounded-lg border border-emerald-700 px-3 py-2 text-sm font-semibold text-emerald-800 hover:bg-emerald-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 dark:border-emerald-500 dark:text-emerald-300 dark:hover:bg-emerald-950"
                               href="{{ route('dormitory.kasir-kantin.pos') }}">Buka POS Kantin</a>
                        @endif
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[620px] text-left text-sm">
                            <thead class="bg-zinc-50 text-xs text-zinc-500 dark:bg-zinc-800 dark:text-zinc-300">
                                <tr>
                                    <th class="px-4 py-3 font-semibold">Waktu</th>
                                    <th class="px-4 py-3 font-semibold">Nama Santri</th>
                                    <th class="px-4 py-3 font-semibold">Keterangan</th>
                                    <th class="px-4 py-3 font-semibold">Metode</th>
                                    <th class="px-4 py-3 text-right font-semibold">Nominal</th>
                                    <th class="px-4 py-3 text-right font-semibold">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                                @forelse ($canteenTransactionsList as $transaction)
                                    <tr>
                                        <td class="whitespace-nowrap px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $transaction->created_at?->format('H:i') ?: '-' }}</td>
                                        <td class="px-4 py-3 font-semibold text-slate-950 dark:text-white">{{ $transaction->wallet?->displayStudentName() ?: ($transaction->description ?: 'Pembeli Tunai') }}</td>
                                        <td class="max-w-48 px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $transaction->description ?: $transaction->reference ?: 'Pembelian kantin' }}</td>
                                        <td class="px-4 py-3">
                                            @if (($transaction->payment_method ?: 'qr') === 'cash')
                                                <span class="rounded-md border border-amber-200 bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-800 dark:border-amber-800 dark:bg-amber-950 dark:text-amber-200">Tunai</span>
                                            @else
                                                <span class="rounded-md border border-emerald-200 bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-200">QR Santri</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3 text-right font-bold text-slate-950 dark:text-white">Rp {{ number_format((int) $transaction->amount, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-right"><span class="rounded-md border border-emerald-200 bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-200">Berhasil</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-zinc-500">Belum ada transaksi kantin hari ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="min-w-0 rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900" aria-labelledby="stok-kantin">
                    <div class="border-b border-zinc-100 px-4 py-4 dark:border-zinc-800">
                        <flux:heading id="stok-kantin">Stok &amp; Ketersediaan Menu Kantin Hari Ini</flux:heading>
                    </div>
                    <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($canteenStockItems as $item)
                            <article class="px-4 py-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-950 dark:text-white">{{ $item['name'] }}</p>
                                        <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ $item['sold'] }} terjual hari ini</p>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <p class="font-mono text-sm font-bold text-slate-950 dark:text-white">{{ $item['remaining'] }} tersisa</p>
                                        <span class="mt-1 inline-flex rounded-md px-2 py-1 text-xs font-semibold {{ $item['status'] === 'Menipis' ? 'bg-amber-100 text-amber-900 dark:bg-amber-950 dark:text-amber-200' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200' }}">{{ $item['status'] }}</span>
                                    </div>
                                </div>
                                <div class="mt-3 h-2 overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800" role="progressbar" aria-label="Progress keterjualan {{ $item['name'] }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $item['progress'] }}">
                                    <div class="h-full bg-amber-500" style="width: {{ $item['progress'] }}%"></div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            </div>
        @elseif ($isGateOfficer)
            <div class="grid min-w-0 gap-4 xl:grid-cols-2">
                <section class="min-w-0 rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900" aria-labelledby="santri-di-luar">
                    <div class="border-b border-zinc-100 px-4 py-4 dark:border-zinc-800">
                        <flux:heading id="santri-di-luar">Daftar Santri di Luar Pondok</flux:heading>
                    </div>
                    <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse ($outsideLeaves as $leave)
                            <article class="flex items-center justify-between gap-3 px-4 py-4">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-slate-950 dark:text-white">{{ $leave->displayStudentName() }}</p>
                                    <p class="mt-1 text-xs text-zinc-500">{{ $leave->destination ?: 'Tujuan belum diisi' }}</p>
                                </div>
                                <div class="shrink-0 text-right">
                                    <p class="text-xs font-semibold {{ $leave->end_at && $leave->end_at->isPast() ? 'text-red-700 dark:text-red-300' : 'text-zinc-500 dark:text-zinc-400' }}">{{ $leave->end_at?->format('d/m/Y H:i') ?: 'Tanpa batas' }}</p>
                                    <p class="mt-1 text-xs text-zinc-500">Batas kembali</p>
                                </div>
                            </article>
                        @empty
                            <div class="px-4 py-10 text-center">
                                <p class="font-semibold text-slate-900 dark:text-white">Tidak ada santri di luar</p>
                                <p class="mt-1 text-sm text-zinc-500">Belum ada izin yang sedang keluar.</p>
                            </div>
                        @endforelse
                    </div>
                </section>

                <section class="min-w-0 rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900" aria-labelledby="log-gerbang">
                    <div class="border-b border-zinc-100 px-4 py-4 dark:border-zinc-800">
                        <flux:heading id="log-gerbang">Log Scan Gerbang Terbaru</flux:heading>
                    </div>
                    <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse ($gateLogs as $log)
                            <article class="flex items-start justify-between gap-3 px-4 py-4">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-950 dark:text-white">{{ $log->action === 'returned' ? 'Santri kembali' : 'Santri keluar gerbang' }}</p>
                                    <p class="mt-1 break-words text-xs text-zinc-500">{{ $log->leaveRequest?->displayStudentName() ?: 'Santri tidak tersedia' }}</p>
                                    @if ($log->notes)
                                        <p class="mt-1 text-xs text-zinc-500">{{ $log->notes }}</p>
                                    @endif
                                </div>
                                <p class="shrink-0 text-xs text-zinc-500">{{ $log->created_at?->format('d/m H:i') ?: '-' }}</p>
                            </article>
                        @empty
                            <div class="px-4 py-10 text-center">
                                <p class="font-semibold text-slate-900 dark:text-white">Belum ada log scan</p>
                                <p class="mt-1 text-sm text-zinc-500">Aktivitas gerbang terbaru akan tampil di sini.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>
        @else
            <div class="grid min-w-0 gap-4 xl:grid-cols-2">
                <section class="min-w-0 rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900" aria-labelledby="pengajuan-terbaru">
                    <div class="flex items-center justify-between border-b border-zinc-100 px-4 py-4 dark:border-zinc-800">
                        <flux:heading id="pengajuan-terbaru">Antrian & Status Izin Terbaru</flux:heading>
                        @if (Route::has($isParent ? 'dormitory.wali-santri.parent-leaves' : 'dormitory.kamtib.leaves'))
                            <a class="min-h-11 inline-flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-emerald-800 hover:bg-emerald-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 dark:text-emerald-300 dark:hover:bg-emerald-950"
                               href="{{ route($isParent ? 'dormitory.wali-santri.parent-leaves' : 'dormitory.kamtib.leaves') }}">Lihat semua</a>
                        @endif
                    </div>
                    <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse ($leaves as $leave)
                            @php
                                $assignment = $roomByStudent->get($leave->student_id);
                                $statusTone = match ($leave->status) {
                                    LeaveRequest::STATUS_APPROVED => 'border-emerald-200 bg-emerald-50 text-emerald-900',
                                    LeaveRequest::STATUS_REJECTED, LeaveRequest::STATUS_CANCELLED => 'border-red-200 bg-red-50 text-red-800',
                                    LeaveRequest::STATUS_VALIDATED_KAMTIB, LeaveRequest::STATUS_RETURNED => 'border-blue-200 bg-blue-50 text-blue-900',
                                    default => 'border-amber-200 bg-amber-50 text-amber-900',
                                };
                            @endphp
                            <article class="flex flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-slate-950 dark:text-white">{{ $leave->displayStudentName() }}</p>
                                    <p class="mt-1 text-xs text-zinc-500">{{ $assignment?->room?->number ? 'Kamar '.$assignment->room->number.' Â· ' : '' }}{{ $leave->destination ?: 'Tujuan belum diisi' }}</p>
                                    <span class="mt-2 inline-flex rounded-md border px-2 py-1 text-xs font-semibold {{ $statusTone }}">{{ $leave->statusLabel() }}</span>
                                </div>
                                @if (Route::has($isParent ? 'dormitory.wali-santri.parent-leaves' : 'dormitory.kamtib.leaves'))
                                    <a href="{{ route($isParent ? 'dormitory.wali-santri.parent-leaves' : 'dormitory.kamtib.leaves') }}"
                                       class="min-h-11 inline-flex shrink-0 items-center justify-center rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 dark:border-zinc-600 dark:text-zinc-100 dark:hover:bg-zinc-800">Lihat Detail</a>
                                @endif
                            </article>
                        @empty
                            <div class="px-4 py-10 text-center">
                                <p class="font-semibold text-slate-900 dark:text-white">Belum ada pengajuan izin</p>
                                <p class="mt-1 text-sm text-zinc-500">Pengajuan terbaru akan muncul di sini.</p>
                            </div>
                        @endforelse
                    </div>
                </section>

                <section class="min-w-0 rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900" aria-labelledby="aktivitas-terbaru">
                    <div class="border-b border-zinc-100 px-4 py-4 dark:border-zinc-800">
                        <flux:heading id="aktivitas-terbaru">{{ $isParent ? 'Aktivitas Dompet & Izin Anak' : 'Aktivitas Gerbang Terbaru' }}</flux:heading>
                    </div>
                    <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse ($activities as $activity)
                            <article class="flex items-start justify-between gap-3 px-4 py-4">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-950 dark:text-white">{{ $activity['title'] }}</p>
                                    <p class="mt-1 break-words text-xs text-zinc-500">{{ $activity['description'] }}</p>
                                </div>
                                <div class="shrink-0 text-right">
                                    @if (! is_null($activity['amount']))
                                        <p class="text-sm font-bold text-slate-900 dark:text-zinc-100">Rp {{ number_format((int) $activity['amount'], 0, ',', '.') }}</p>
                                    @endif
                                    <p class="mt-1 text-xs text-zinc-500">{{ $activity['created_at']?->format('d/m H:i') ?: '-' }}</p>
                                </div>
                            </article>
                        @empty
                            <div class="px-4 py-10 text-center">
                                <p class="font-semibold text-slate-900 dark:text-white">Belum ada aktivitas terbaru</p>
                                <p class="mt-1 text-sm text-zinc-500">Aktivitas terbaru akan tampil di sini.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>
        @endif
    </div>
</x-layouts::app>
