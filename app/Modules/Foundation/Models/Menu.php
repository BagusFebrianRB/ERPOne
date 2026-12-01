<?php

namespace App\Modules\Foundation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Collection;

class Menu extends Model
{
    protected $fillable = [
        'parent_id',
        'label',
        'icon',
        'route_name',
        'permission',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('sort_order');
    }

    public function isLink(): bool
    {
        return filled($this->route_name);
    }

    public static function tree(): Collection
    {
        $activeChildren = fn ($query) => $query->where('is_active', true);

        return static::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with([
                'children' => $activeChildren,
                'children.children' => $activeChildren,
            ])
            ->get();
    }

    public function isActiveFor(?string $routeName): bool
    {
        if ($this->route_name && $this->route_name === $routeName) {
            return true;
        }

        return $this->children->contains(fn ($child) => $child->isActiveFor($routeName));
    }

    public static function trail(?string $routeName): \Illuminate\Support\Collection
    {
        $menu = $routeName ? static::where('route_name', $routeName)->first() : null;
        $trail = collect();

        while ($menu) {
            $trail->prepend($menu);
            $menu = $menu->parent;
        }

        return $trail;
    }
}
