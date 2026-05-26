<?php

declare(strict_types=1);

namespace GoghIdawoodjee\ShortCode;

use Illuminate\Support\ServiceProvider;

class ShortCodeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('shortcode', fn () => new ShortCode());
    }
}
