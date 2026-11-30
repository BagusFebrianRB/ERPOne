<?php

namespace App\Modules\Foundation\Actions;

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;

class SwitchCompany
{
    public function handle(User $user, int $companyId, ?int $branchId = null): void
    {
        $company = $user->companies()
            ->where('companies.is_active', true)
            ->whereKey($companyId)
            ->first();

        if (! $company) {
            throw new AuthorizationException('Kamu tidak punya akses ke company ini.');
        }

        if ($branchId) {
            $branch = $company->branches()->whereKey($branchId)->first();

            if (! $branch) {
                throw new AuthorizationException('Cabang tidak ditemukan di company ini.');
            }
        } else {
            $branch = $company->branches()
                ->where('is_active', true)
                ->orderBy('code')
                ->first();
        }

        $user->forceFill([
            'current_company_id' => $company->id,
            'current_branch_id' => $branch?->id,
        ])->save();
    }
}
