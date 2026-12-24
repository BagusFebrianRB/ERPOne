@props([
    'options' => [],
    'label' => null,
    'placeholder' => 'Pilih...',
    'disabled' => false,
])

@php
    $model = $attributes->wire('model')->value();
@endphp

<div class="flex flex-col gap-2">
    @if ($label)
        <span class="text-sm font-medium text-zinc-800">{{ $label }}</span>
    @endif

    <div x-data="{
        open: false,
        search: '',
        value: null,
        options: @js($options),
        get selectedLabel() {
            const found = this.options.find(o => String(o.value) === String(this.value));
            return found ? found.label : '';
        },
        get filtered() {
            const term = this.search.toLowerCase();
            return term ? this.options.filter(o => o.label.toLowerCase().includes(term)) : this.options;
        },
        choose(option) {
            this.value = option.value;
            this.open = false;
            this.search = '';
        },
    }" x-modelable="value" {{ $attributes->whereStartsWith('wire:model') }}
        x-on:click.outside="open = false" x-on:keydown.escape="open = false" class="relative">
        <button type="button" @disabled($disabled)
            x-on:click="open = !open; $nextTick(() => $refs.search.focus())"
            class="flex h-10 w-full items-center justify-between gap-2 rounded-lg border border-zinc-200 bg-white px-3 text-start text-sm shadow-xs disabled:cursor-not-allowed disabled:opacity-60">
            <span class="truncate" x-text="selectedLabel || @js($placeholder)"
                x-bind:class="selectedLabel ? 'text-zinc-900' : 'text-zinc-400'"></span>
            <flux:icon.chevron-up-down class="size-4 shrink-0 text-zinc-400" />
        </button>

        <div x-show="open" x-cloak x-transition.opacity.duration.100ms
            class="absolute z-50 mt-1 w-full overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-lg">
            <div class="border-b border-zinc-100 p-2">
                <input type="text" x-ref="search" x-model="search" placeholder="Cari..."
                    class="h-9 w-full rounded-lg bg-zinc-50 px-3 text-sm outline-none">
            </div>
            <ul class="max-h-60 overflow-y-auto py-1">
                <template x-for="option in filtered" :key="option.value">
                    <li>
                        <button type="button" x-on:click="choose(option)"
                            class="flex w-full items-center justify-between gap-2 px-3 py-2 text-start text-sm hover:bg-zinc-50"
                            x-bind:class="String(option.value) === String(value) ? 'font-semibold text-accent' : 'text-zinc-700'">
                            <span x-text="option.label"></span>
                            <span x-show="String(option.value) === String(value)">
                                <flux:icon.check class="size-4" />
                            </span>
                        </button>
                    </li>
                </template>
                <li x-show="filtered.length === 0" class="px-3 py-2 text-sm text-zinc-500">Tidak ditemukan.</li>
            </ul>
        </div>
    </div>

    @if ($model)
        @error($model)
            <span class="text-sm text-red-600">{{ $message }}</span>
        @enderror
    @endif
</div>
