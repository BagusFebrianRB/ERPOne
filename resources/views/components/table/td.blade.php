@props(['align' => 'start', 'hideMobile' => false])

<td
    {{ $attributes->class([
        'whitespace-nowrap px-3 py-3 text-zinc-600 sm:px-5',
        'text-start' => $align === 'start',
        'text-center' => $align === 'center',
        'text-end' => $align === 'end',
        'hidden md:table-cell' => $hideMobile,
    ]) }}>
    {{ $slot }}
</td>
