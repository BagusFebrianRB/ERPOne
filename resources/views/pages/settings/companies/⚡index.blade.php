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
    <x-page-toolbar search-placeholder="Cari kode atau nama company" add-label="Tambah company" />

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
                    <x-status-badge :active="$company->is_active" />
                </x-table.td>
                <x-table.td align="end" hide-mobile>
                    <x-table.edit-button :id="$company->id" />
                </x-table.td>
            </x-table.row>
        @empty
            <x-table.empty>{{ $search ? 'Tidak ada company yang cocok.' : 'Belum ada company.' }}</x-table.empty>
        @endforelse
    </x-table>

    <x-form-modal entity="company" :editing="$editingId">
        <div class="grid gap-4 sm:grid-cols-3">
            <flux:input wire:model="code" label="Kode" class="uppercase" />
            <div class="sm:col-span-2">
                <flux:input wire:model="name" label="Nama" />
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-select-search wire:model="business_entity_id" label="Badan usaha" placeholder="Pilih badan usaha"
                :options="$this->businessEntities->map(fn ($entity) => ['value' => $entity->id, 'label' => $entity->code.' · '.$entity->name])" />
            <flux:input wire:model="npwp" label="NPWP" />
        </div>

        <flux:textarea wire:model="address" label="Alamat" rows="2" />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-select-search wire:model.live="province_id" label="Provinsi" placeholder="Pilih provinsi"
                :options="$this->provinces->map(fn ($province) => ['value' => $province->id, 'label' => $province->name])" />

            <x-select-search wire:model="city_id" wire:key="city-select-{{ $province_id ?? 'none' }}"
                label="Kota/Kabupaten" placeholder="Pilih kota" :disabled="! $province_id"
                :options="$this->cities->map(fn ($city) => ['value' => $city->id, 'label' => $city->name])" />
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <flux:input wire:model="postal_code" label="Kode pos" />
            <flux:input wire:model="phone" label="Telepon" />
            <flux:input wire:model="email" label="Email" type="email" />
        </div>

        <x-form.active-toggle label="Company aktif" />
    </x-form-modal>
</div>
