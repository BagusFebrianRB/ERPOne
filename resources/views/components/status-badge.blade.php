@props(['active' => true, 'activeLabel' => 'Aktif', 'inactiveLabel' => 'Nonaktif'])

<x-badge :color="$active ? 'green' : 'gray'">
    {{ $active ? $activeLabel : $inactiveLabel }}
</x-badge>
