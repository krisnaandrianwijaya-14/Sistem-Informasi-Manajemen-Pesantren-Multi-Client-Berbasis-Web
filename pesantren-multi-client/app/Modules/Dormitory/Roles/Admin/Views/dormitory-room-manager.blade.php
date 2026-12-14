<?php

use App\Concerns\ScopedToClient;
use App\Models\Dormitory;
use App\Models\Room;
use Illuminate\Validation\Rule;
use Livewire\Component;

new class extends Component
{
    public ?int $selectedDormitoryId = null;

    // Form Modal Gedung Asrama
    public bool $isDormModalOpen = false;
    public ?int $editingDormId = null;
    public string $dormName = '';
    public string $dormCode = '';
    public string $dormGender = 'putra';
    public string $dormDescription = '';
    public bool $dormIsActive = true;

    // Form Modal Kamar
    public bool $isRoomModalOpen = false;
    public ?int $editingRoomId = null;
    public ?int $roomDormitoryId = null;
    public string $roomNumber = '';
    public int $roomFloor = 1;
    public int $roomCapacity = 4;
    public string $roomStatus = 'available';
    public string $roomNotes = '';

    public function selectDormitory(?int $dormId): void
    {
        $this->selectedDormitoryId = $dormId;
    }

    public function openCreateDormModal(): void
    {
        $this->resetValidation();
        $this->editingDormId = null;
        $this->dormName = '';
        $this->dormCode = '';
        $this->dormGender = 'putra';
        $this->dormDescription = '';
        $this->dormIsActive = true;
        $this->isDormModalOpen = true;
    }

    public function openEditDormModal(int $dormId): void
    {
        $dorm = Dormitory::findOrFail($dormId);
        $this->resetValidation();
        $this->editingDormId = $dorm->id;
        $this->dormName = $dorm->name;
        $this->dormCode = $dorm->code;
        $this->dormGender = $dorm->gender;
        $this->dormDescription = (string) ($dorm->description ?? '');
        $this->dormIsActive = (bool)$dorm->is_active;
        $this->isDormModalOpen = true;
    }

    public function closeDormModal(): void
    {
        $this->isDormModalOpen = false;
    }

    public function saveDormitory(): void
    {
        $clientId = ScopedToClient::currentClientId();

        $validated =$this->validate([
            'dormName' => ['required', 'string', 'max:100'],
            'dormCode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('dormitories', 'code')
                    ->where('client_id', $clientId)
                    ->ignore($this->editingDormId),
            ],
            'dormGender' => ['required', 'in:putra,putri'],
            'dormDescription' => ['nullable', 'string', 'max:500'],
            'dormIsActive' => ['boolean'],
        ], [
            'dormName.required' => 'Nama gedung asrama wajib diisi.',
            'dormCode.required' => 'Kode gedung wajib diisi.',
            'dormCode.unique' => 'Kode gedung sudah digunakan.',
        ]);

        $payload = [
            'client_id' => $clientId,
            'name' => trim($validated['dormName']),
            'code' => strtoupper(trim($validated['dormCode'])),
            'gender' => $validated['dormGender'],
            'description' => filled($validated['dormDescription']) ? trim($validated['dormDescription']) : null,
            'is_active' => $validated['dormIsActive'],
        ];

        if ($this->editingDormId) {
            Dormitory::findOrFail($this->editingDormId)->update($payload);
            session()->flash('dorm_success', 'Data gedung asrama berhasil diperbarui.');
        } else {
            $created = Dormitory::create($payload);
            $this->selectedDormitoryId =$created->id;
            session()->flash('dorm_success', 'Gedung asrama baru berhasil ditambahkan.');
        }

        $this->closeDormModal();
    }

    public function deleteDormitory(int $dormId): void
    {
        $dorm = Dormitory::withCount('rooms')->findOrFail($dormId);

        if ($dorm->rooms_count > 0) {
            session()->flash('dorm_error', 'Hapus atau pindahkan seluruh kamar di gedung ini terlebih dahulu.');
            return;
        }

        $dorm->delete();

        if ($this->selectedDormitoryId === $dormId) {$this->selectedDormitoryId = null;
        }

        session()->flash('dorm_success', 'Gedung asrama berhasil dihapus.');
    }

    public function openCreateRoomModal(?int $presetDormId = null): void
    {
        $this->resetValidation();$this->editingRoomId = null;
        $this->roomDormitoryId = $presetDormId ?? $this->selectedDormitoryId ?? Dormitory::value('id');
        $this->roomNumber = '';$this->roomFloor = 1;
        $this->roomCapacity = 4;
        $this->roomStatus = 'available';
        $this->roomNotes = '';$this->isRoomModalOpen = true;
    }

    public function openEditRoomModal(int $roomId): void
    {
        $room = Room::findOrFail($roomId);$this->resetValidation();
        $this->editingRoomId =$room->id;
        $this->roomDormitoryId =$room->dormitory_id;
        $this->roomNumber =$room->number;
        $this->roomFloor = (int)$room->floor;
        $this->roomCapacity = (int)$room->capacity;
        $this->roomStatus =$room->status;
        $this->roomNotes = (string) ($room->notes ?? '');
        $this->isRoomModalOpen = true;
    }

    public function closeRoomModal(): void
    {
        $this->isRoomModalOpen = false;
    }

    public function saveRoom(): void
    {
        $clientId = ScopedToClient::currentClientId();

        $validated =$this->validate([
            'roomDormitoryId' => ['required', 'integer', 'exists:dormitories,id'],
            'roomNumber' => [
                'required',
                'string',
                'max:20',
                Rule::unique('rooms', 'number')
                    ->where('client_id', $clientId)
                    ->where('dormitory_id', $this->roomDormitoryId)
                    ->ignore($this->editingRoomId),
            ],
            'roomFloor' => ['required', 'integer', 'min:1', 'max:20'],
            'roomCapacity' => ['required', 'integer', 'min:1', 'max:100'],
            'roomStatus' => ['required', 'in:available,full,maintenance'],
            'roomNotes' => ['nullable', 'string', 'max:300'],
        ], [
            'roomDormitoryId.required' => 'Pilih gedung asrama terlebih dahulu.',
            'roomNumber.required' => 'Nomor kamar wajib diisi.',
            'roomNumber.unique' => 'Nomor kamar sudah ada di gedung ini.',
        ]);

        $payload = [
            'client_id' => $clientId,
            'dormitory_id' => (int) $validated['roomDormitoryId'],
            'number' => strtoupper(trim($validated['roomNumber'])),
            'floor' => (int) $validated['roomFloor'],
            'capacity' => (int) $validated['roomCapacity'],
            'status' => $validated['roomStatus'],
            'notes' => filled($validated['roomNotes']) ? trim($validated['roomNotes']) : null,
        ];

        if ($this->editingRoomId) {
            Room::findOrFail($this->editingRoomId)->update($payload);
            session()->flash('dorm_success', 'Data kamar berhasil diperbarui.');
        } else {
            Room::create($payload);
            session()->flash('dorm_success', 'Kamar baru berhasil ditambahkan.');
        }

        $this->closeRoomModal();
    }

    public function deleteRoom(int $roomId): void
    {
        Room::findOrFail($roomId)->delete();
        session()->flash('dorm_success', 'Kamar berhasil dihapus.');
    }

    public function render()
    {
        $dormitories = Dormitory::withCount('rooms')->orderBy('name')->get();

        $rooms = Room::with('dormitory')
            ->when($this->selectedDormitoryId, fn ($q) => $q->where('dormitory_id',$this->selectedDormitoryId))
            ->orderBy('dormitory_id')
            ->orderBy('floor')
            ->orderBy('number')
            ->get();

        return view('dormitory::Admin.Views.dormitory-room-manager', [
            'dormitories' => $dormitories,
            'rooms' => $rooms,
        ]);
    }
};
?>

<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">Manajemen Gedung Asrama & Kamar</h1>
            <p class="text-sm text-slate-500">Kelola data kompleks asrama putra/putri, nomor kamar, lantai, dan kapasitas hunian.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <button
                type="button"
                wire:click="openCreateDormModal"
                class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-emerald-600 bg-emerald-50 px-4 py-2 text-sm font-medium text-emerald-700 hover:bg-emerald-100"
            >
                + Tambah Gedung
            </button>
            <button
                type="button"
                wire:click="openCreateRoomModal"
                class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700"
            >
                + Tambah Kamar
            </button>
        </div>
    </div>

    @if (session()->has('dorm_success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('dorm_success') }}
        </div>
    @endif

    @if (session()->has('dorm_error'))
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            {{ session('dorm_error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Daftar Gedung Asrama --}}
        <div class="space-y-3 rounded-xl border border-slate-200 bg-white p-4">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold text-slate-800">Daftar Gedung ({{ $dormitories->count() }})</h2>
                @if ($selectedDormitoryId)
                    <button
                        type="button"
                        wire:click="selectDormitory(null)"
                        class="text-xs font-medium text-emerald-700 hover:underline"
                    >
                        Tampilkan Semua
                    </button>
                @endif
            </div>

            <div class="space-y-2">
                @forelse ($dormitories as $dorm)
                    <div
                        wire:key="dorm-{{ $dorm->id }}"
                        class="rounded-lg border p-3 transition {{ $selectedDormitoryId ===$dorm->id ? 'border-emerald-500 bg-emerald-50/50' : 'border-slate-200 hover:bg-slate-50' }}"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <button
                                type="button"
                                wire:click="selectDormitory({{ $dorm->id }})"
                                class="flex-1 text-left"
                            >
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-xs font-semibold text-emerald-700">{{ $dorm->code }}</span>
                                    <span class="rounded px-1.5 py-0.5 text-[10px] font-medium uppercase {{ $dorm->gender === 'putra' ? 'bg-sky-100 text-sky-800' : 'bg-pink-100 text-pink-800' }}">
                                        {{ $dorm->gender }}
                                    </span>
                                </div>
                                <p class="mt-1 font-medium text-slate-900">{{ $dorm->name }}</p>
                                <p class="text-xs text-slate-500">{{ $dorm->rooms_count }} Kamar</p>
                            </button>

                            <div class="flex items-center gap-1">
                                <button
                                    type="button"
                                    wire:click="openEditDormModal({{ $dorm->id }})"
                                    class="rounded px-2 py-1 text-xs text-slate-600 hover:bg-slate-200"
                                >
                                    Edit
                                </button>
                                <button
                                    type="button"
                                    wire:click="deleteDormitory({{ $dorm->id }})"
                                    wire:confirm="Hapus gedung asrama ini?"
                                    class="rounded px-2 py-1 text-xs text-rose-600 hover:bg-rose-50"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-slate-500">
                        Belum ada gedung asrama. Klik <strong>+ Tambah Gedung</strong> untuk memulai.
                    </p>
                @endforelse
            </div>
        </div>

        {{-- Tabel Kamar --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white lg:col-span-2">
            <div class="border-b border-slate-200 px-4 py-3">
                <h2 class="text-sm font-semibold text-slate-800">Daftar Kamar ({{ $rooms->count() }})</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Gedung</th>
                            <th class="px-4 py-3">Kamar & Lantai</th>
                            <th class="px-4 py-3">Kapasitas</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($rooms as $room)
                            <tr wire:key="room-{{ $room->id }}" class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $room->dormitory?->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    <p class="font-mono font-semibold text-slate-800">Kamar {{ $room->number }}</p>
                                    <p class="text-xs text-slate-500">Lantai {{ $room->floor }}</p>
                                </td>
                                <td class="px-4 py-3 text-slate-700">
                                    {{ $room->capacity }} Santri
                                </td>
                                <td class="px-4 py-3">
                                    @if ($room->status === 'available')
                                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800">Tersedia</span>
                                    @elseif ($room->status === 'full')
                                        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800">Penuh</span>
                                    @else
                                        <span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-medium text-slate-700">Perbaikan</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex gap-1.5">
                                        <button
                                            type="button"
                                            wire:click="openEditRoomModal({{ $room->id }})"
                                            class="min-h-[34px] rounded-md border border-slate-300 px-2.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="deleteRoom({{ $room->id }})"
                                            wire:confirm="Hapus kamar ini?"
                                            class="min-h-[34px] rounded-md px-2.5 text-xs font-medium text-rose-600 hover:bg-rose-50"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">
                                    Belum ada data kamar. Pastikan gedung sudah dibuat lalu klik <strong>+ Tambah Kamar</strong>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Gedung Asrama --}}
    @if ($isDormModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-slate-900">
                    {{ $editingDormId ? 'Edit Gedung Asrama' : 'Tambah Gedung Asrama' }}
                </h3>

                <form wire:submit="saveDormitory" class="mt-4 space-y-3">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Nama Gedung</label>
                        <input type="text" wire:model="dormName" placeholder="Contoh: Gedung Al-Ghazali" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
                        @error('dormName') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-700">Kode Gedung</label>
                            <input type="text" wire:model="dormCode" placeholder="Contoh: GD-A" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
                            @error('dormCode') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-700">Peruntukan</label>
                            <select wire:model="dormGender" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
                                <option value="putra">Asrama Putra</option>
                                <option value="putri">Asrama Putri</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Keterangan (Opsional)</label>
                        <textarea rows="2" wire:model="dormDescription" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="closeDormModal" class="min-h-[42px] rounded-lg border border-slate-300 px-4 text-sm font-medium text-slate-700">Batal</button>
                        <button type="submit" class="min-h-[42px] rounded-lg bg-emerald-600 px-4 text-sm font-medium text-white hover:bg-emerald-700">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal Kamar --}}
    @if ($isRoomModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-slate-900">
                    {{ $editingRoomId ? 'Edit Data Kamar' : 'Tambah Kamar Baru' }}
                </h3>

                <form wire:submit="saveRoom" class="mt-4 space-y-3">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Gedung Asrama</label>
                        <select wire:model="roomDormitoryId" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
                            <option value="">-- Pilih Gedung --</option>
                            @foreach ($dormitories as $dorm)
                                <option value="{{ $dorm->id }}">{{ $dorm->name }} ({{ ucfirst($dorm->gender) }})</option>
                            @endforeach
                        </select>
                        @error('roomDormitoryId') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-700">No. Kamar</label>
                            <input type="text" wire:model="roomNumber" placeholder="101" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
                            @error('roomNumber') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-700">Lantai</label>
                            <input type="number" min="1" wire:model="roomFloor" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-700">Kapasitas</label>
                            <input type="number" min="1" wire:model="roomCapacity" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Status Kamar</label>
                        <select wire:model="roomStatus" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
                            <option value="available">Tersedia</option>
                            <option value="full">Penuh</option>
                            <option value="maintenance">Perbaikan</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="closeRoomModal" class="min-h-[42px] rounded-lg border border-slate-300 px-4 text-sm font-medium text-slate-700">Batal</button>
                        <button type="submit" class="min-h-[42px] rounded-lg bg-emerald-600 px-4 text-sm font-medium text-white hover:bg-emerald-700">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>