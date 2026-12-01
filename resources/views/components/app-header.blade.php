@php
    $trail = \App\Modules\Foundation\Models\Menu::trail(request()->route()?->getName());
    $user = auth()->user();
    $role = $user->getRoleNames()->first() ?? 'Pengguna';
@endphp

<header class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-3xl bg-white px-5 py-3">
    <div class="flex min-w-0 flex-col gap-0.5">
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-zinc-500">
            @foreach ($trail as $crumb)
                @unless ($loop->first)
                    <flux:icon.chevron-right class="size-3" />
                @endunless
                <span @class(['font-semibold text-accent' => $loop->last])>{{ $crumb->label }}</span>
            @endforeach
        </nav>
        <h1 class="truncate text-xl font-semibold text-zinc-900">{{ $trail->last()?->label ?? config('app.name') }}</h1>
    </div>

    <div class="flex flex-1 items-center justify-end gap-2">
        <label class="hidden h-11 max-w-sm flex-1 items-center gap-2 rounded-full bg-erp-surface px-4 md:flex">
            <flux:icon.magnifying-glass class="size-4 text-zinc-500" />
            <span class="sr-only">Cari</span>
            <input type="search" placeholder="Cari dokumen, item, customer"
                class="min-w-0 flex-1 border-0 bg-transparent text-sm outline-none placeholder:text-zinc-500">
            <kbd class="rounded-md bg-zinc-200 px-1.5 py-0.5 text-[11px] font-semibold text-zinc-600">Ctrl K</kbd>
        </label>

        <button type="button" aria-label="Approval"
            class="flex size-11 items-center justify-center rounded-full border border-zinc-200 text-zinc-700 hover:bg-zinc-50">
            <flux:icon.check-badge class="size-5" />
        </button>

        <button type="button" aria-label="Notifikasi"
            class="flex size-11 items-center justify-center rounded-full border border-zinc-200 text-zinc-700 hover:bg-zinc-50">
            <flux:icon.bell class="size-5" />
        </button>

        <flux:dropdown position="bottom" align="end" class="hidden lg:block">
            <button type="button" class="flex items-center gap-3 rounded-full py-1 ps-1 pe-3 hover:bg-zinc-50">
                <span
                    class="flex size-10 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-800">
                    {{ $user->initials() }}
                </span>
                <span class="flex flex-col text-start leading-tight">
                    <span class="text-sm font-semibold text-zinc-900">{{ $user->name }}</span>
                    <span class="text-xs text-zinc-500">{{ $role }}</span>
                </span>
                <flux:icon.chevron-down class="size-4 text-zinc-400" />
            </button>

            <flux:menu class="w-56">
                <div class="px-2 py-1.5">
                    <div class="text-sm font-semibold text-zinc-900">{{ $user->name }}</div>
                    <div class="truncate text-xs text-zinc-500">{{ $user->email }}</div>
                </div>
                <flux:menu.separator />
                <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>Settings</flux:menu.item>
                <flux:menu.separator />
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle"
                        class="w-full cursor-pointer">
                        Log out
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </div>
</header>
