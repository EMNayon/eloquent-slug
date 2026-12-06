<?php

namespace Sanvalabs\EloquentSlug;

use Illuminate\Support\ServiceProvider;

class EloquentSlugServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/eloquent-slug.php', 'eloquent-slug');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/eloquent-slug.php' => config_path('eloquent-slug.php'),
        ], 'eloquent-slug-config');
    }
}
