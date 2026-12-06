<?php

namespace Sanvalabs\EloquentSlug;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * @mixin Model
 */
trait HasSlug
{
    /**
     * Laravel calls boot{TraitName}() automatically when the model boots.
     */
    public static function bootHasSlug(): void
    {
        static::saving(function (Model $model) {
            $model->generateSlug();
        });
    }

    public static function findBySlug(string $slug): ?static
    {
        return static::where((new static)->getSlugColumn(), $slug)->first();
    }

    public function getSlugSource(): string
    {
        return property_exists($this, 'slugFrom') ? $this->slugFrom : config('eloquent-slug.source');
    }

    public function getSlugColumn(): string
    {
        return property_exists($this, 'slugColumn') ? $this->slugColumn : config('eloquent-slug.column');
    }

    protected function generateSlug(): void
    {
        $column = $this->getSlugColumn();

        // A slug that was set by hand is kept as it is.
        if ($this->isDirty($column) && filled($this->{$column})) {
            $this->{$column} = $this->makeUniqueSlug($this->{$column});

            return;
        }

        $isNew = ! $this->exists || blank($this->{$column});
        $titleChanged = $this->isDirty($this->getSlugSource()) && config('eloquent-slug.regenerate_on_update');

        if ($isNew || $titleChanged) {
            $this->{$column} = $this->makeUniqueSlug((string) $this->{$this->getSlugSource()});
        }
    }

    protected function makeUniqueSlug(string $value): string
    {
        $slug = $this->slugify($value);
        $unique = $slug;
        $count = 2;

        while ($this->slugExists($unique)) {
            $unique = $slug.config('eloquent-slug.separator').$count++;
        }

        return $unique;
    }

    protected function slugify(string $value): string
    {
        $separator = config('eloquent-slug.separator');

        if (! config('eloquent-slug.keep_unicode')) {
            return Str::slug($value, $separator);
        }

        // \p{L} letters, \p{M} marks (Bangla vowel signs like া ি), \p{N} numbers.
        $slug = preg_replace('/[^\p{L}\p{M}\p{N}]+/u', $separator, mb_strtolower($value));

        return trim($slug, $separator);
    }

    protected function slugExists(string $slug): bool
    {
        return static::where($this->getSlugColumn(), $slug)
            ->when($this->exists, fn ($query) => $query->whereKeyNot($this->getKey()))
            ->exists();
    }
}
