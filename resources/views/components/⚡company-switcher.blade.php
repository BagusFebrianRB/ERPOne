<?php

use App\Modules\Foundation\Actions\SwitchCompany;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    #[Computed]
    public function companies()
    {
        return auth()
            ->user()
            ->companies()
            ->where('companies.is_active', true)
            ->with(['branches' => fn($query) => $query->where('is_active', true)->orderBy('name')])
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function currentCompany()
    {
        return auth()->user()->currentCompany;
    }

    #[Computed]
    public function currentBranch()
    {
        return auth()->user()->currentBranch;
    }

    #[Computed]
    public function initials(): string
    {
        if (!$this->currentCompany) {
            return '?';
        }

        return Str::of($this->currentCompany->name)
            ->explode(' ')
            ->slice(-2)
            ->map(fn($word) => Str::upper(Str::substr($word, 0, 1)))
            ->join('');
    }

    public function switchTo(int $companyId, int $branchId): void
    {
        app(SwitchCompany::class)->handle(auth()->user(), $companyId, $branchId);

        $this->redirect(request()->header('Referer') ?? route('dashboard'), navigate: true);
    }
};
?>

<div class="px-1 lg:sidebar-collapsed:px-0">
    @if ($this->companies->isEmpty())
        <flux:text size="sm">Belum punya akses company.</flux:text>
    @else
        <flux:dropdown position="bottom" align="start" class="w-full">
            <button type="button"
                class="flex w-full items-center gap-3 rounded-xl border border-zinc-200 bg-zinc-100 p-2.5 text-start transition-all duration-300 lg:sidebar-collapsed:border-transparent lg:sidebar-collapsed:bg-transparent lg:sidebar-collapsed:p-1">
                <div
                    class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-emerald-700 text-xs font-bold text-white">
                    {{ $this->initials }}
                </div>
                <div class="min-w-0 flex-1 leading-tight lg:sidebar-collapsed:hidden">
                    <div class="truncate text-sm font-semibold">{{ $this->currentCompany?->name ?? 'Pilih company' }}
                    </div>
                    <div class="truncate text-xs text-zinc-500 dark:text-zinc-400">
                        {{ $this->currentBranch?->name ?? 'Belum pilih cabang' }}</div>
                </div>
                <flux:icon.chevron-up-down class="size-4 text-zinc-400 lg:sidebar-collapsed:hidden" />
            </button>

            <flux:menu class="w-64">
                @foreach ($this->companies as $company)
                    <flux:menu.group :heading="$company->name">
                        @forelse ($company->branches as $branch)
                            @if ($branch->id === $this->currentBranch?->id)
                                <flux:menu.item icon="check"
                                    wire:click="switchTo({{ $company->id }}, {{ $branch->id }})">
                                    {{ $branch->name }}
                                </flux:menu.item>
                            @else
                                <flux:menu.item wire:click="switchTo({{ $company->id }}, {{ $branch->id }})">
                                    {{ $branch->name }}
                                </flux:menu.item>
                            @endif
                        @empty
                            <flux:menu.item disabled>Belum ada cabang</flux:menu.item>
                        @endforelse
                    </flux:menu.group>
                @endforeach
            </flux:menu>
        </flux:dropdown>
    @endif
</div>
