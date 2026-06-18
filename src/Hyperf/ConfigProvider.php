<?php

declare(strict_types=1);

namespace Ayd\Authorize\Hyperf;

use Ayd\Authorize\ResourceAbilitiesResolver;

class ConfigProvider
{
    public function __invoke(): array
    {
        return [
            "dependencies" => [
                ResourceAbilitiesResolver::class =>
                    ResourceAbilitiesResolver::class,
            ],
        ];
    }
}
