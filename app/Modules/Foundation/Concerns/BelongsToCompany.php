<?php

namespace App\Modules\Foundation\Concerns;

use App\Modules\Foundation\Models\Company;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait BelongsToCompany
{
    protected static function bootBelongsToCompany(): void
    {
        static::addGlobalScope('company', function (Builder $query) {
            if (! Auth::check()) {
                return;
            }

            $companyId = Auth::user()->current_company_id;
            $table = $query->getModel()->getTable();

            if ($companyId) {
                $query->where($table.'.company_id', $companyId);
            } else {
                $query->whereRaw('1 = 0');
            }
        });

        static::creating(function ($model) {
            if (empty($model->company_id) && Auth::check()) {
                $model->company_id = Auth::user()->current_company_id;
            }
        });
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
