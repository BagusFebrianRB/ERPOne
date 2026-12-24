@props(['variant' => 'primary', 'type' => 'button'])

<button type="{{ $type }}"
    {{ $attributes->class([
        'inline-flex h-10 items-center justify-center gap-2 rounded-full px-5 text-sm font-semibold transition disabled:cursor-not-allowed disabled:opacity-50',
        'bg-accent text-white hover:opacity-90' => $variant === 'primary',
        'border border-zinc-300 text-zinc-700 hover:bg-zinc-50' => $variant === 'outline',
    ]) }}>
    {{ $slot }}
</button>
