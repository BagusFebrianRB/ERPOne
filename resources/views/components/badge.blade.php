@props(['color' => 'gray'])

<span
    {{ $attributes->class([
        'inline-block rounded-md px-2 py-0.5 text-xs font-semibold',
        'bg-emerald-50 text-emerald-800' => $color === 'green',
        'bg-zinc-100 text-zinc-600' => $color === 'gray',
        'bg-orange-50 text-orange-800' => $color === 'orange',
        'bg-blue-50 text-blue-800' => $color === 'blue',
        'bg-red-50 text-red-800' => $color === 'red',
    ]) }}>
    {{ $slot }}
</span>
