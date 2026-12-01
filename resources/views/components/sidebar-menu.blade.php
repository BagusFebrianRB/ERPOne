@php
    $menus = \App\Modules\Foundation\Models\Menu::tree();
    $current = request()->route()?->getName();
@endphp

<nav class="flex flex-col gap-1 text-sm" x-data="{ flyout: null }">
    @foreach ($menus as $module)
        @if ($module->isLink())
            <x-sidebar-menu.link :menu="$module" :current="$current" />
        @else
            @php($moduleActive = $module->isActiveFor($current))

            <div x-data="{ open: $persist(false).as('sidebar-{{ $module->id }}') }"
                 x-init="{{ $moduleActive ? 'open = true' : '' }}">

                <button type="button" x-ref="trigger"
                    x-on:click="mini ? (flyout = flyout === {{ $module->id }} ? null : {{ $module->id }}) : (open = !open)"
                    x-bind:class="mini && flyout === {{ $module->id }} && 'bg-zinc-100'"
                    @class([
                        'flex w-full items-center gap-3 rounded-xl px-3 py-2 font-medium lg:sidebar-collapsed:rounded-full lg:sidebar-collapsed:py-3',
                        'text-zinc-900 lg:sidebar-collapsed:bg-accent lg:sidebar-collapsed:text-white' => $moduleActive,
                        'text-zinc-700 hover:bg-zinc-100' => ! $moduleActive,
                    ])>
                    <flux:icon :name="$module->icon ?? 'squares-2x2'"
                        :class="$moduleActive ? 'size-5 shrink-0 text-accent lg:sidebar-collapsed:text-white' : 'size-5 shrink-0 text-zinc-500'" />
                    <span class="flex-1 text-start transition-opacity duration-200 lg:sidebar-collapsed:opacity-0">{{ $module->label }}</span>
                    <flux:icon.chevron-down class="size-4 shrink-0 text-zinc-400 transition duration-200 lg:sidebar-collapsed:opacity-0" x-bind:class="open && 'rotate-180'" />
                </button>

                {{-- Isi modul saat sidebar lebar --}}
                <div x-show="open && !mini" x-collapse class="ms-5 mt-1 border-s border-zinc-200 ps-3">
                    @foreach ($module->children as $group)
                        @if ($group->isLink())
                            <x-sidebar-menu.link :menu="$group" :current="$current" />
                        @else
                            <div x-data="{ open: $persist(true).as('sidebar-{{ $group->id }}') }" class="mb-1">
                                <button type="button" x-on:click="open = !open"
                                    class="flex w-full items-center justify-between rounded-md px-2 py-1.5 text-xs font-semibold uppercase tracking-wide text-zinc-500 hover:text-zinc-700">
                                    {{ $group->label }}
                                    <flux:icon.chevron-down class="size-3 transition-transform duration-200" x-bind:class="open && 'rotate-180'" />
                                </button>
                                <div x-show="open" x-collapse class="flex flex-col gap-0.5">
                                    @foreach ($group->children as $item)
                                        <x-sidebar-menu.link :menu="$item" :current="$current" />
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                {{-- Panel melayang saat sidebar ciut --}}
                <template x-teleport="body">
                    <div x-show="mini && flyout === {{ $module->id }}"
                         x-anchor.right-start.offset.12="$refs.trigger"
                         x-on:click.outside="if (flyout === {{ $module->id }}) flyout = null"
                         x-on:keydown.escape.window="flyout = null"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-x-2"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="z-50 w-60 rounded-2xl border border-zinc-200 bg-white p-2 text-sm shadow-lg">
                        <div class="px-3 py-1.5 font-semibold text-zinc-900">{{ $module->label }}</div>
                        @foreach ($module->children as $group)
                            <div class="mt-1">
                                <div class="px-3 py-1 text-xs font-semibold uppercase tracking-wide text-zinc-500">{{ $group->label }}</div>
                                @foreach ($group->children as $item)
                                    <x-sidebar-menu.link :menu="$item" :current="$current" />
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </template>
            </div>
        @endif
    @endforeach
</nav>
