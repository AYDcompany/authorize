<?php

declare(strict_types=1);

namespace InfCompany\Authorize\Contracts;

use InfCompany\Authorize\ResourceAbilitiesResolver;

interface HasResourceAbilities
{
    public function resolveAbilities(mixed $user = null): array|ResourceAbilitiesResolver;
}
