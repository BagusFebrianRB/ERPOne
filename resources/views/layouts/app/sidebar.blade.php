@php($sidebarCollapsed = request()->cookie('sidebar_collapsed') === '1')
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-erp-bg"
        x-data="{
            collapsed: @js($sidebarCollapsed),
            ready: false,
            desktop: window.matchMedia('(min-width: 1024px)').matches,
            get mini() { return this.collapsed && this.desktop },
        }"
        x-init="requestAnimationFrame(() => ready = true);
                $watch('collapsed', value => document.cookie = 'sidebar_collapsed=' + (value ? 1 : 0) + ';path=/;max-age=31536000;samesite=lax')"
        x-on:resize.window="desktop = window.matchMedia('(min-width: 1024px)').matches"
        x-bind:data-sidebar-ready="ready ? '' : null">
        <flux:sidebar sticky collapsible="mobile"
            class="overflow-x-hidden whitespace-nowrap border-0 bg-white lg:m-3 lg:h-[calc(100dvh-1.5rem)] lg:rounded-3xl lg:data-sidebar-collapsed:w-[68px] lg:data-sidebar-collapsed:px-3"
            :data-sidebar-collapsed="$sidebarCollapsed ? '' : null"
            x-bind:data-sidebar-collapsed="collapsed ? '' : null">
            <flux:sidebar.header>
                <div class="flex items-center gap-2">
                    <button type="button" x-on:click="collapsed = !collapsed" aria-label="Buka/tutup sidebar"
                        class="hidden size-11 shrink-0 items-center justify-center rounded-lg text-zinc-500 hover:bg-zinc-100 hover:text-zinc-800 lg:flex">
                        <flux:icon.bars-3 class="size-5" />
                    </button>
                    <div class="transition-opacity duration-200 lg:sidebar-collapsed:opacity-0">
                        <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                    </div>
                </div>
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <livewire:company-switcher />

            <div class="-mx-1 min-h-0 flex-1 overflow-y-auto overflow-x-hidden px-1 [scrollbar-width:thin]">
                <x-sidebar-menu />
            </div>


            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
