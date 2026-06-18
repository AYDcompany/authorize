<?php

declare(strict_types=1);

namespace InfCompany\Authorize\Laravel;

use Illuminate\Support\ServiceProvider;
use InfCompany\Authorize\ResourceAbilitiesResolver;

class AuthorizeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ResourceAbilitiesResolver::class, fn (): ResourceAbilitiesResolver => ResourceAbilitiesResolver::make());
    }
}
