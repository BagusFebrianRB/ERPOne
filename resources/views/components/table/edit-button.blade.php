@props(['id', 'method' => 'edit', 'label' => 'Ubah'])

<button type="button" wire:click.stop="{{ $method }}({{ $id }})"
    {{ $attributes->class('rounded-full border border-zinc-200 px-3 py-1 text-xs font-semibold text-zinc-700 hover:bg-white') }}>
    {{ $label }}
</button>
