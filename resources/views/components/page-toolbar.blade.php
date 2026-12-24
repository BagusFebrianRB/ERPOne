@props([
    'searchPlaceholder' => 'Cari...',
    'addLabel' => 'Tambah',
])

<div class="flex flex-wrap items-center justify-between gap-3">
    <label class="flex h-11 w-full max-w-sm items-center gap-2 rounded-full bg-white px-4">
        <flux:icon.magnifying-glass class="size-4 text-zinc-500" />
        <span class="sr-only">{{ $searchPlaceholder }}</span>
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ $searchPlaceholder }}"
            class="min-w-0 flex-1 border-0 bg-transparent text-sm outline-none placeholder:text-zinc-500">
    </label>

    <x-button wire:click="create" class="h-11">
        <flux:icon.plus class="size-4" /> {{ $addLabel }}
    </x-button>
</div>
