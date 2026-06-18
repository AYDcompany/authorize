<?php

declare(strict_types=1);

namespace InfCompany\Authorize\Hyperf;

use InfCompany\Authorize\ResourceAbilitiesResolver;

class ConfigProvider
{
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                ResourceAbilitiesResolver::class => ResourceAbilitiesResolver::class,
            ],
        ];
    }
}
