<?php

use App\Modules\Foundation\Models\Company;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    public string $search = '';

    #[Computed]
    public function companies()
    {
        return Company::query()
            ->with(['businessEntity', 'city'])
            ->withCount('branches')
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', "%{$this->search}%")->orWhere('code', 'like', "%{$this->search}%");
                });
            })
            ->orderBy('name')
            ->get();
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

        <button type="button" disabled
            class="flex h-11 items-center gap-2 rounded-full bg-accent px-5 text-sm font-semibold text-white opacity-50">
            <flux:icon.plus class="size-4" /> Tambah company
        </button>
    </div>

    <div class="overflow-hidden rounded-3xl bg-white">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-sm">
                <thead>
                    <tr
                        class="border-b border-zinc-100 text-start text-xs font-semibold uppercase tracking-wide text-zinc-500">
                        <th class="px-5 py-3 text-start">Kode</th>
                        <th class="px-5 py-3 text-start">Nama</th>
                        <th class="px-5 py-3 text-start">Kota</th>
                        <th class="px-5 py-3 text-end">Cabang</th>
                        <th class="px-5 py-3 text-start">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($this->companies as $company)
                        <tr class="border-b border-zinc-50 last:border-0 hover:bg-zinc-50">
                            <td class="px-5 py-3 font-semibold text-zinc-900">{{ $company->code }}</td>
                            <td class="px-5 py-3">
                                <div class="font-medium text-zinc-900">{{ $company->name }}</div>
                                @if ($company->businessEntity)
                                    <div class="text-xs text-zinc-500">{{ $company->businessEntity->name }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-zinc-600">{{ $company->city?->name ?? '-' }}</td>
                            <td class="px-5 py-3 text-end text-zinc-600">{{ $company->branches_count }}</td>
                            <td class="px-5 py-3">
                                @if ($company->is_active)
                                    <span
                                        class="rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-800">Aktif</span>
                                @else
                                    <span
                                        class="rounded-md bg-zinc-100 px-2 py-0.5 text-xs font-semibold text-zinc-600">Nonaktif</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-zinc-500">
                                {{ $search ? 'Tidak ada company yang cocok.' : 'Belum ada company.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
