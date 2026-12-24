<div {{ $attributes->class('overflow-hidden rounded-3xl bg-white') }}>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            @isset($head)
                <thead>
                    <tr class="border-b border-zinc-200 bg-zinc-50 text-xs font-semibold uppercase tracking-wide text-zinc-500">
                        {{ $head }}
                    </tr>
                </thead>
            @endisset
            <tbody>
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
