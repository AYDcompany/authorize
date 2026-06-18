<?php

declare(strict_types=1);

namespace Ayd\Authorize\Contracts;

use Ayd\Authorize\ResourceAbilitiesResolver;

interface HasResourceAbilities
{
    public function resolveAbilities(
        mixed $user = null,
    ): array|ResourceAbilitiesResolver;
}
