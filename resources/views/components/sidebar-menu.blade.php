@php
    $menus = \App\Modules\Foundation\Models\Menu::tree();
    $current = request()->route()?->getName();
@endphp

<nav class="flex flex-col gap-1 text-sm">
    @foreach ($menus as $module)
        @if ($module->isLink())
            <x-sidebar-menu.link :menu="$module" :current="$current" />
        @else
            <div x-data="{ open: $persist(false).as('sidebar-{{ $module->id }}') }" x-init="{{ $module->isActiveFor($current) ? 'open = true' : '' }}">
                <button type="button" x-on:click="open = !open"
                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2 font-medium text-zinc-700 hover:bg-zinc-100">
                    <flux:icon :name="$module->icon ?? 'squares-2x2'" class="size-5 text-zinc-500" />
                    <span class="flex-1 text-start">{{ $module->label }}</span>
                    <flux:icon.chevron-down class="size-4 text-zinc-400 transition"
                        x-bind:class="open && 'rotate-180'" />
                </button>

                <div x-show="open" x-collapse class="ms-5 mt-1 border-s border-zinc-200 ps-3">
                    @foreach ($module->children as $group)
                        @if ($group->isLink())
                            <x-sidebar-menu.link :menu="$group" :current="$current" />
                        @else
                            <div x-data="{ open: $persist(true).as('sidebar-{{ $group->id }}') }" class="mb-1">
                                <button type="button" x-on:click="open = !open"
                                    class="flex w-full items-center justify-between rounded-md px-2 py-1.5 text-xs font-semibold uppercase tracking-wide text-zinc-500 hover:text-zinc-700">
                                    {{ $group->label }}
                                    <flux:icon.chevron-down class="size-3 transition"
                                        x-bind:class="open && 'rotate-180'" />
                                </button>
                                <div x-show="open" x-collapse class="flex flex-col">
                                    @foreach ($group->children as $item)
                                        <x-sidebar-menu.link :menu="$item" :current="$current" />
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
</nav>
