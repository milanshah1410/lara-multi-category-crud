<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'depth',
        'path',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'depth'     => 'integer',
    ];

    // ─── Relationships ─────────────────────────────────────────────

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')
                    ->orderBy('name');
    }

    // Recursive eager-loadable children
    public function allChildren(): HasMany
    {
        return $this->children()->with('allChildren');
    }

    // ─── Scopes ────────────────────────────────────────────────────

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAtDepth($query, int $depth)
    {
        return $query->where('depth', $depth);
    }

    // ─── Accessors ─────────────────────────────────────────────────

    public function getBreadcrumbAttribute(): array
    {
        if (!$this->path) return [$this->name];

        $ids   = explode('/', $this->path);
        $names = Category::whereIn('id', $ids)
                         ->orderByRaw('FIELD(id, ' . implode(',', $ids) . ')')
                         ->pluck('name')
                         ->toArray();
        $names[] = $this->name;
        return $names;
    }

    // ─── Lifecycle Hooks ───────────────────────────────────────────

    protected static function booted(): void
    {
        static::creating(function (Category $cat) {
            // Auto-generate slug if not provided
            if (!$cat->slug) {
                $cat->slug = self::uniqueSlug($cat->name);
            }

            // Compute depth and path from parent
            if ($cat->parent_id) {
                $parent    = Category::find($cat->parent_id);
                $cat->depth = $parent->depth + 1;
                $cat->path  = $parent->path
                    ? $parent->path . '/' . $parent->id
                    : (string) $parent->id;
            } else {
                $cat->depth = 0;
                $cat->path  = null;
            }
        });

        static::updating(function (Category $cat) {
            if ($cat->isDirty('parent_id')) {
                // Recompute depth & path when parent changes
                if ($cat->parent_id) {
                    $parent    = Category::find($cat->parent_id);
                    $cat->depth = $parent->depth + 1;
                    $cat->path  = $parent->path
                        ? $parent->path . '/' . $parent->id
                        : (string) $parent->id;
                } else {
                    $cat->depth = 0;
                    $cat->path  = null;
                }
            }
        });

        // After moving a category, cascade depth/path updates to all descendants
        static::updated(function (Category $cat) {
            if ($cat->wasChanged('parent_id')) {
                self::cascadeDepthPath($cat);
            }
        });
    }

    // ─── Helpers ───────────────────────────────────────────────────

    /**
     * Recursively cascade depth and path updates to all descendants.
     */
    public static function cascadeDepthPath(Category $parent): void
    {
        foreach ($parent->children as $child) {
            $child->depth = $parent->depth + 1;
            $child->path  = $parent->path
                ? $parent->path . '/' . $parent->id
                : (string) $parent->id;
            $child->saveQuietly();
            self::cascadeDepthPath($child);
        }
    }

    /**
     * Generate a unique slug.
     */
    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base  = Str::slug($name);
        $slug  = $base;
        $i     = 1;

        while (
            Category::where('slug', $slug)
                    ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                    ->exists()
        ) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    /**
     * Return full tree as nested array (for JSON / JS rendering).
     */
    public static function tree(): array
    {
        $roots = Category::with('allChildren')
                         ->roots()
                         ->active()
                         ->orderBy('name')
                         ->get();

        return self::toNestedArray($roots);
    }

    private static function toNestedArray($nodes): array
    {
        return $nodes->map(function (Category $n) {
            return [
                'id'       => $n->id,
                'name'     => $n->name,
                'slug'     => $n->slug,
                'depth'    => $n->depth,
                'children' => self::toNestedArray($n->allChildren),
            ];
        })->all();
    }

    /**
     * Flat list for <select> dropdowns, indented by depth.
     */
    public static function flatDropdown(?int $excludeId = null): array
    {
        $all = Category::active()
                       ->orderBy('path')
                       ->get();

        return $all->filter(fn($c) => $c->id !== $excludeId)
                   ->map(fn($c) => [
                       'id'    => $c->id,
                       'label' => str_repeat('— ', $c->depth) . $c->name,
                       'depth' => $c->depth,
                   ])
                   ->values()
                   ->all();
    }

    /**
     * Check if this category is a leaf (no children).
     */
    public function isLeaf(): bool
    {
        return $this->children()->count() === 0;
    }

    /**
     * Get all ancestors ordered from root to direct parent.
     */
    public function ancestors(): \Illuminate\Support\Collection
    {
        if (!$this->path) return collect();

        $ids = explode('/', $this->path);
        return Category::whereIn('id', $ids)
                       ->orderByRaw('FIELD(id, ' . implode(',', $ids) . ')')
                       ->get();
    }
}
