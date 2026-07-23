<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = $model->generateUniqueSlug();
            }
        });
    }

    /**
     * Build a unique slug from the model's slug source, appending
     * -2, -3, ... when the base slug is already taken.
     */
    public function generateUniqueSlug(): string
    {
        $base = Str::slug($this->{$this->slugSource()});
        $slug = $base;
        $suffix = 2;

        while ($this->slugExists($slug)) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    protected function slugExists(string $slug): bool
    {
        $query = in_array(SoftDeletes::class, class_uses_recursive(static::class))
            ? static::withTrashed()
            : static::query();

        return $query->where('slug', $slug)
            ->when($this->exists, fn ($q) => $q->where($this->getKeyName(), '!=', $this->getKey()))
            ->exists();
    }

    /**
     * The attribute the slug is derived from. Override in the model if needed.
     */
    protected function slugSource(): string
    {
        return 'title';
    }
}
