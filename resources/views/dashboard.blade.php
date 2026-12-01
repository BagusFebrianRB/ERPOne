<x-layouts::app :title="__('Dashboard')">
    @php
        $user = auth()->user();

        $kpis = [
            ['label' => 'Penjualan bulan ini', 'value' => 'Rp 640 jt', 'note' => '▲ 8,4% dari bulan lalu', 'hero' => true],
            ['label' => 'Piutang jatuh tempo', 'value' => 'Rp 176 jt', 'note' => '14 faktur · 5 customer', 'hero' => false],
            ['label' => 'Nilai persediaan', 'value' => 'Rp 1,92 M', 'note' => '3 gudang · 1.284 SKU', 'hero' => false],
            ['label' => 'Menunggu approval', 'value' => '7', 'note' => '4 PO · 2 SO · 1 jurnal', 'hero' => false],
        ];

        $week = [
            ['day' => 'Sen', 'value' => 62, 'state' => 'past'],
            ['day' => 'Sel', 'value' => 88, 'state' => 'past'],
            ['day' => 'Rab', 'value' => 74, 'state' => 'today'],
            ['day' => 'Kam', 'value' => 0, 'state' => 'future'],
            ['day' => 'Jum', 'value' => 0, 'state' => 'future'],
            ['day' => 'Sab', 'value' => 0, 'state' => 'future'],
            ['day' => 'Min', 'value' => 0, 'state' => 'future'],
        ];

        $docs = [
            ['type' => 'SO', 'partner' => 'TB Sinar Abadi', 'no' => 'SO/2026/12/0121', 'status' => 'Posted'],
            ['type' => 'PO', 'partner' => 'PT Semen Indonesia', 'no' => 'PO/2026/12/0042', 'status' => 'Pending'],
            ['type' => 'GR', 'partner' => 'CV Cat Warna', 'no' => 'GR/2026/12/0037', 'status' => 'Partial'],
            ['type' => 'DO', 'partner' => 'TB Maju Jaya', 'no' => 'DO/2026/12/0096', 'status' => 'Posted'],
            ['type' => 'PR', 'partner' => 'Gudang Sidoarjo', 'no' => 'PR/2026/12/0015', 'status' => 'Draft'],
            ['type' => 'SO', 'partner' => 'UD Karya Bangun', 'no' => 'SO/2026/12/0124', 'status' => 'Pending'],
        ];

        $statusClasses = [
            'Posted' => 'bg-emerald-50 text-emerald-800',
            'Pending' => 'bg-orange-50 text-orange-800',
            'Partial' => 'bg-blue-50 text-blue-800',
            'Draft' => 'bg-zinc-100 text-zinc-700',
        ];

        $customers = [
            ['name' => 'TB Sinar Abadi', 'amount' => 'Rp 86 jt'],
            ['name' => 'TB Maju Jaya', 'amount' => 'Rp 71 jt'],
            ['name' => 'UD Karya Bangun', 'amount' => 'Rp 58 jt'],
            ['name' => 'CV Bangun Sejahtera', 'amount' => 'Rp 44 jt'],
        ];

        $targetPercent = 68;
    @endphp

    <div class="flex flex-col gap-4">

        {{-- Baris judul + tombol --}}
        <div class="flex flex-wrap items-end justify-between gap-3">
            <p class="text-sm text-zinc-500">
                Ringkasan {{ $user->currentCompany?->name ?? '-' }} · {{ $user->currentBranch?->name ?? '-' }}
            </p>
            <div class="flex flex-wrap gap-2">
                <button type="button" class="flex h-11 items-center gap-2 rounded-full bg-accent px-5 text-sm font-semibold text-white">
                    <flux:icon.plus class="size-4" /> Transaksi baru
                </button>
                <button type="button" class="h-11 rounded-full border-[1.5px] border-zinc-900 px-5 text-sm font-semibold text-zinc-900">
                    Import data
                </button>
            </div>
        </div>

        {{-- Kartu angka --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($kpis as $kpi)
                <div @class([
                    'flex min-h-36 flex-col gap-4 rounded-3xl p-5',
                    'bg-erp-dark text-white' => $kpi['hero'],
                    'bg-white text-zinc-900' => ! $kpi['hero'],
                ])>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium">{{ $kpi['label'] }}</span>
                        <span @class([
                            'flex size-8 items-center justify-center rounded-full',
                            'bg-white text-erp-dark' => $kpi['hero'],
                            'border-[1.5px] border-zinc-900' => ! $kpi['hero'],
                        ])>
                            <flux:icon.arrow-up-right class="size-4" />
                        </span>
                    </div>
                    <span class="text-3xl font-semibold tracking-tight">{{ $kpi['value'] }}</span>
                    <span @class([
                        'text-xs font-medium',
                        'text-emerald-200' => $kpi['hero'],
                        'text-zinc-500' => ! $kpi['hero'],
                    ])>{{ $kpi['note'] }}</span>
                </div>
            @endforeach
        </div>

        <div class="grid gap-4 lg:grid-cols-4">

            {{-- Grafik penjualan minggu ini --}}
            <section class="flex flex-col gap-4 rounded-3xl bg-white p-5 lg:col-span-2">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold">Penjualan minggu ini</h2>
                    <span class="text-xs text-zinc-500">juta Rp</span>
                </div>
                <div class="flex h-44 items-end justify-between gap-3">
                    @foreach ($week as $day)
                        <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                            @if ($day['state'] === 'today')
                                <span class="rounded-md bg-emerald-50 px-1.5 py-0.5 text-[11px] font-semibold text-accent">{{ $day['value'] }}</span>
                            @endif
                            <div @class([
                                    'w-full max-w-12 rounded-full',
                                    'bg-accent' => $day['state'] === 'past',
                                    'bg-emerald-300' => $day['state'] === 'today',
                                    'border border-zinc-300' => $day['state'] === 'future',
                                ])
                                style="height: {{ $day['state'] === 'future' ? 55 : $day['value'] }}%;
                                       {{ $day['state'] === 'future' ? 'background: repeating-linear-gradient(135deg, #cbd5d1 0 3px, transparent 3px 8px);' : '' }}">
                            </div>
                            <span class="text-xs text-zinc-500">{{ $day['day'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Perlu tindakan --}}
            <section class="flex flex-col gap-2 rounded-3xl bg-white p-5">
                <h2 class="font-semibold">Perlu tindakan</h2>
                <p class="mt-2 text-lg font-semibold leading-snug text-erp-dark">PO ke PT Semen Indonesia menunggu approval kamu</p>
                <p class="text-xs text-zinc-500">PO/2026/12/0042 · Rp 74,4 jt · level 2 dari 2</p>
                <button type="button" class="mt-auto h-11 rounded-full bg-erp-dark text-sm font-semibold text-white">
                    Review sekarang
                </button>
            </section>

            {{-- Dokumen terbaru --}}
            <section class="flex flex-col gap-3 rounded-3xl bg-white p-5 lg:row-span-2">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold">Dokumen terbaru</h2>
                    <a href="#" class="rounded-full border-[1.5px] border-zinc-900 px-3 py-1 text-xs font-semibold text-zinc-900">Semua</a>
                </div>
                @foreach ($docs as $doc)
                    <div class="flex items-center gap-3">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-zinc-100 text-[11px] font-bold text-zinc-700">
                            {{ $doc['type'] }}
                        </span>
                        <div class="flex min-w-0 flex-1 flex-col">
                            <span class="truncate text-sm font-semibold">{{ $doc['partner'] }}</span>
                            <span class="text-xs text-zinc-500">{{ $doc['no'] }}</span>
                        </div>
                        <span class="rounded-md px-2 py-0.5 text-[11px] font-semibold {{ $statusClasses[$doc['status']] }}">
                            {{ $doc['status'] }}
                        </span>
                    </div>
                @endforeach
            </section>

            {{-- Customer teratas --}}
            <section class="flex flex-col gap-3 rounded-3xl bg-white p-5">
                <h2 class="font-semibold">Customer teratas</h2>
                @foreach ($customers as $customer)
                    <div class="flex items-center gap-3">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-800">
                            {{ \Illuminate\Support\Str::initials($customer['name']) }}
                        </span>
                        <div class="flex flex-col">
                            <span class="text-sm font-semibold">{{ $customer['name'] }}</span>
                            <span class="text-xs text-zinc-500">{{ $customer['amount'] }} bulan ini</span>
                        </div>
                    </div>
                @endforeach
            </section>

            {{-- Target penjualan --}}
            <section class="flex flex-col gap-2 rounded-3xl bg-white p-5">
                <h2 class="font-semibold">Target penjualan</h2>
                <div class="relative flex justify-center pt-2">
                    <svg role="img" aria-label="{{ $targetPercent }} persen dari target" viewBox="0 0 220 124" class="w-full max-w-56">
                        <path d="M 20 110 A 90 90 0 0 1 200 110" fill="none" stroke="#E6EAE8" stroke-width="24" stroke-linecap="round" />
                        <path d="M 20 110 A 90 90 0 0 1 200 110" fill="none" stroke="currentColor" stroke-width="24" stroke-linecap="round"
                              pathLength="100" stroke-dasharray="{{ $targetPercent }} 100" class="text-accent" />
                    </svg>
                    <div class="absolute inset-x-0 bottom-0 flex flex-col items-center">
                        <span class="text-3xl font-bold tracking-tight">{{ $targetPercent }}%</span>
                        <span class="text-xs text-zinc-500">Rp 640 jt dari Rp 940 jt</span>
                    </div>
                </div>
            </section>

            {{-- Stok kritis --}}
            <section class="flex flex-col gap-3 rounded-3xl bg-erp-dark p-5 text-white">
                <h2 class="font-semibold">Stok kritis</h2>
                <span class="text-4xl font-semibold tracking-tight">3 item</span>
                <span class="text-xs text-emerald-100">di bawah stok minimum {{ $user->currentBranch?->name ?? '' }}</span>
                <a href="#" class="mt-auto flex h-11 items-center justify-center rounded-full bg-white text-sm font-semibold text-erp-dark">
                    Buat Purchase Request
                </a>
            </section>
        </div>
    </div>
</x-layouts::app>
