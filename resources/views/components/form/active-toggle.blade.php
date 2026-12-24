@props(['label' => 'Aktif', 'model' => 'is_active'])

<label x-show="$wire.editingId" class="flex items-center gap-2 text-sm text-zinc-700">
    <input type="checkbox" wire:model="{{ $model }}" class="size-4 rounded accent-[var(--color-accent)]">
    {{ $label }}
</label>
