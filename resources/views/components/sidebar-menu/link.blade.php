@props(['menu', 'current' => null])

@php
    $available = \Illuminate\Support\Facades\Route::has($menu->route_name);
    $active = $available && $menu->route_name === $current;
@endphp

@if ($available)
    <a href="{{ route($menu->route_name) }}" wire:navigate title="{{ $menu->label }}"
        @class([
            'flex items-center gap-3 rounded-xl px-3 py-2 lg:sidebar-collapsed:rounded-full lg:sidebar-collapsed:py-3',
            'bg-accent font-semibold text-white' => $active,
            'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900' => ! $active,
        ])>
        @if ($menu->icon)
            <flux:icon :name="$menu->icon" class="size-5 shrink-0" />
        @endif
        <span class="transition-opacity duration-200 lg:sidebar-collapsed:opacity-0">{{ $menu->label }}</span>
    </a>
@else
    <span class="flex cursor-not-allowed items-center gap-3 rounded-xl px-3 py-2 text-zinc-400" title="Halaman belum dibuat">
        {{ $menu->label }}
    </span>
@endif
