<?php

declare(strict_types=1);

namespace Ayd\Authorize\Laravel;

use Illuminate\Support\ServiceProvider;
use Ayd\Authorize\ResourceAbilitiesResolver;

class AuthorizeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            ResourceAbilitiesResolver::class,
            fn(): ResourceAbilitiesResolver => ResourceAbilitiesResolver::make(),
        );
    }
}
