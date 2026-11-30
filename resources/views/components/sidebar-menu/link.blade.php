@props(['menu', 'current' => null])

@php
    $available = \Illuminate\Support\Facades\Route::has($menu->route_name);
    $active = $available && $menu->route_name === $current;
@endphp

@if ($available)
    <a href="{{ route($menu->route_name) }}" wire:navigate @class([
        'flex items-center gap-3 rounded-lg px-3 py-2',
        'bg-zinc-100 font-semibold text-zinc-900' => $active,
        'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-900' => !$active,
    ])>
        @if ($menu->icon)
            <flux:icon :name="$menu->icon" class="size-5" />
        @endif
        {{ $menu->label }}
    </a>
@else
    <span class="flex cursor-not-allowed items-center gap-3 rounded-lg px-3 py-2 text-zinc-400"
        title="Halaman belum dibuat">
        {{ $menu->label }}
    </span>
@endif
