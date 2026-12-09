<?php

use App\Modules\Foundation\Models\BusinessEntity;
use App\Modules\Foundation\Models\City;
use App\Modules\Foundation\Models\Company;
use App\Modules\Foundation\Models\Province;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    public string $search = '';

    public bool $showForm = false;
    public ?int $editingId = null;

    public string $code = '';
    public string $name = '';
    public $business_entity_id = null;
    public string $npwp = '';
    public string $address = '';
    public $province_id = null;
    public $city_id = null;
    public string $postal_code = '';
    public string $phone = '';
    public string $email = '';
    public bool $is_active = true;

    #[Computed]
    public function companies()
    {
        return Company::query()
            ->with(['businessEntity', 'city'])
            ->withCount('branches')
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', "%{$this->search}%")
                        ->orWhere('code', 'like', "%{$this->search}%");
                });
            })
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function businessEntities()
    {
        return BusinessEntity::where('is_active', true)->orderBy('code')->get();
    }

    #[Computed]
    public function provinces()
    {
        return Province::orderBy('name')->get();
    }

    #[Computed]
    public function cities()
    {
        return $this->province_id
            ? City::where('province_id', $this->province_id)->orderBy('name')->get()
            : collect();
    }

    public function updatedProvinceId(): void
    {
        $this->city_id = null;
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $this->resetForm();

        $company = Company::findOrFail($id);
        $this->editingId = $company->id;
        $this->fill($company->only([
            'code', 'name', 'business_entity_id', 'province_id', 'city_id', 'is_active',
        ]));
        $this->npwp = $company->npwp ?? '';
        $this->postal_code = $company->postal_code ?? '';
        $this->phone = $company->phone ?? '';
        $this->email = $company->email ?? '';
        $this->address = $company->address ?? '';

        $this->showForm = true;
    }

    protected function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:20', Rule::unique('companies', 'code')->ignore($this->editingId)],
            'name' => ['required', 'string', 'max:255'],
            'business_entity_id' => ['nullable', 'exists:business_entities,id'],
            'npwp' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'province_id' => ['nullable', 'exists:provinces,id'],
            'city_id' => ['nullable', Rule::exists('cities', 'id')->where('province_id', $this->province_id)],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'is_active' => ['boolean'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'code' => 'kode',
            'name' => 'nama',
            'city_id' => 'kota',
        ];
    }

    public function save(): void
    {
        $data = $this->validate();
        $data['code'] = Str::upper($data['code']);
        $data = array_map(fn ($value) => $value === '' ? null : $value, $data);

        if ($this->editingId) {
            Company::findOrFail($this->editingId)->update($data);
        } else {
            Company::create($data);
        }

        $this->showForm = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingId', 'code', 'name', 'business_entity_id', 'npwp', 'address',
            'province_id', 'city_id', 'postal_code', 'phone', 'email', 'is_active',
        ]);
        $this->resetValidation();
    }
};
?>

<div class="flex flex-col gap-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <label class="flex h-11 w-full max-w-sm items-center gap-2 rounded-full bg-white px-4">
            <flux:icon.magnifying-glass class="size-4 text-zinc-500" />
            <span class="sr-only">Cari company</span>
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari kode atau nama company"
                class="min-w-0 flex-1 border-0 bg-transparent text-sm outline-none placeholder:text-zinc-500">
        </label>

        <button type="button" wire:click="create"
            class="flex h-11 items-center gap-2 rounded-full bg-accent px-5 text-sm font-semibold text-white">
            <flux:icon.plus class="size-4" /> Tambah company
        </button>
    </div>

    <x-table>
        <x-slot:head>
            <x-table.th>Kode</x-table.th>
            <x-table.th>Nama</x-table.th>
            <x-table.th hide-mobile>Kota</x-table.th>
            <x-table.th hide-mobile>Telepon</x-table.th>
            <x-table.th align="end" hide-mobile>Cabang</x-table.th>
            <x-table.th>Status</x-table.th>
            <x-table.th hide-mobile><span class="sr-only">Aksi</span></x-table.th>
        </x-slot:head>

        @forelse ($this->companies as $company)
            <x-table.row wire:key="company-{{ $company->id }}" wire:click="edit({{ $company->id }})" class="cursor-pointer">
                <x-table.td class="font-semibold text-zinc-900">{{ $company->code }}</x-table.td>
                <x-table.td>
                    <div class="font-medium text-zinc-900">{{ $company->name }}</div>
                    @if ($company->businessEntity)
                        <div class="text-xs text-zinc-500">{{ $company->businessEntity->name }}</div>
                    @endif
                </x-table.td>
                <x-table.td hide-mobile>{{ $company->city?->name ?? '-' }}</x-table.td>
                <x-table.td hide-mobile>{{ $company->phone ?? '-' }}</x-table.td>
                <x-table.td align="end" hide-mobile>{{ $company->branches_count }}</x-table.td>
                <x-table.td>
                    @if ($company->is_active)
                        <x-badge color="green">Aktif</x-badge>
                    @else
                        <x-badge>Nonaktif</x-badge>
                    @endif
                </x-table.td>
                <x-table.td align="end" hide-mobile>
                    <button type="button" wire:click.stop="edit({{ $company->id }})"
                        class="rounded-full border border-zinc-200 px-3 py-1 text-xs font-semibold text-zinc-700 hover:bg-white">
                        Ubah
                    </button>
                </x-table.td>
            </x-table.row>
        @empty
            <x-table.empty>{{ $search ? 'Tidak ada company yang cocok.' : 'Belum ada company.' }}</x-table.empty>
        @endforelse
    </x-table>

    <flux:modal wire:model.self="showForm" class="w-full md:w-[36rem]">
        <form wire:submit="save" class="flex flex-col gap-5">
            <flux:heading size="lg">{{ $editingId ? 'Ubah company' : 'Tambah company' }}</flux:heading>

            <div class="grid gap-4 sm:grid-cols-3">
                <flux:input wire:model="code" label="Kode" class="uppercase" />
                <div class="sm:col-span-2">
                    <flux:input wire:model="name" label="Nama" />
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <flux:select wire:model="business_entity_id" label="Badan usaha" placeholder="Pilih badan usaha">
                    @foreach ($this->businessEntities as $entity)
                        <flux:select.option value="{{ $entity->id }}">{{ $entity->code }} · {{ $entity->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:input wire:model="npwp" label="NPWP" />
            </div>

            <flux:textarea wire:model="address" label="Alamat" rows="2" />

            <div class="grid gap-4 sm:grid-cols-2">
                <flux:select wire:model.live="province_id" label="Provinsi" placeholder="Pilih provinsi">
                    @foreach ($this->provinces as $province)
                        <flux:select.option value="{{ $province->id }}">{{ $province->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:select wire:model="city_id" label="Kota/Kabupaten" placeholder="Pilih kota" :disabled="! $province_id">
                    @foreach ($this->cities as $city)
                        <flux:select.option value="{{ $city->id }}">{{ $city->name }}</flux:select.option>
                    @endforeach
                </flux:select>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <flux:input wire:model="postal_code" label="Kode pos" />
                <flux:input wire:model="phone" label="Telepon" />
                <flux:input wire:model="email" label="Email" type="email" />
            </div>

            @if ($editingId)
                <label class="flex items-center gap-2 text-sm text-zinc-700">
                    <input type="checkbox" wire:model="is_active" class="size-4 rounded accent-[var(--color-accent)]">
                    Company aktif
                </label>
            @endif

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <button type="button" class="h-10 rounded-full border border-zinc-300 px-5 text-sm font-semibold text-zinc-700">Batal</button>
                </flux:modal.close>
                <button type="submit" class="h-10 rounded-full bg-accent px-5 text-sm font-semibold text-white">
                    Simpan
                </button>
            </div>
        </form>
    </flux:modal>
</div>
