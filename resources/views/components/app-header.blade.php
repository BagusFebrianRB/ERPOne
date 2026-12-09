@php
    $trail = \App\Modules\Foundation\Models\Menu::trail(request()->route()?->getName());
    $user = auth()->user();
    $role = $user->getRoleNames()->first() ?? 'Pengguna';
@endphp

<header class="mb-6 flex items-center gap-3 rounded-3xl bg-white px-4 py-3 sm:px-5">
    <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

    <div class="flex min-w-0 flex-1 flex-col gap-0.5">
        <nav aria-label="Breadcrumb" class="hidden items-center gap-1.5 text-xs text-zinc-500 sm:flex">
            @foreach ($trail as $crumb)
                @unless ($loop->first)
                    <flux:icon.chevron-right class="size-3" />
                @endunless
                <span @class(['font-semibold text-accent' => $loop->last])>{{ $crumb->label }}</span>
            @endforeach
        </nav>
        <h1 class="truncate text-lg font-semibold text-zinc-900 sm:text-xl">{{ $trail->last()?->label ?? config('app.name') }}</h1>
    </div>

    <div class="flex shrink-0 items-center gap-2">
        <label class="hidden h-11 w-72 items-center gap-2 rounded-full bg-erp-surface px-4 xl:flex">
            <flux:icon.magnifying-glass class="size-4 text-zinc-500" />
            <span class="sr-only">Cari</span>
            <input type="search" placeholder="Cari dokumen, item, customer"
                class="min-w-0 flex-1 border-0 bg-transparent text-sm outline-none placeholder:text-zinc-500">
            <kbd class="rounded-md bg-zinc-200 px-1.5 py-0.5 text-[11px] font-semibold text-zinc-600">Ctrl K</kbd>
        </label>

        <button type="button" aria-label="Approval"
            class="hidden size-11 items-center justify-center rounded-full border border-zinc-200 text-zinc-700 hover:bg-zinc-50 sm:flex">
            <flux:icon.check-badge class="size-5" />
        </button>

        <button type="button" aria-label="Notifikasi"
            class="flex size-11 items-center justify-center rounded-full border border-zinc-200 text-zinc-700 hover:bg-zinc-50">
            <flux:icon.bell class="size-5" />
        </button>

        <flux:dropdown position="bottom" align="end">
            <button type="button" class="flex items-center gap-3 rounded-full p-0.5 hover:bg-zinc-50 sm:py-1 sm:ps-1 sm:pe-3">
                <span class="flex size-10 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-800">
                    {{ $user->initials() }}
                </span>
                <span class="hidden flex-col text-start leading-tight sm:flex">
                    <span class="text-sm font-semibold text-zinc-900">{{ $user->name }}</span>
                    <span class="text-xs text-zinc-500">{{ $role }}</span>
                </span>
                <flux:icon.chevron-down class="hidden size-4 text-zinc-400 sm:block" />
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
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full cursor-pointer">
                        Log out
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </div>
</header>
