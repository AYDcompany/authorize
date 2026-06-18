<?php

declare(strict_types=1);

namespace InfCompany\Authorize\Concerns;

use InfCompany\Authorize\ResourceAbilitiesResolver;

trait HasResourceAbilities
{
    public function abilities(mixed $user = null): array
    {
        $abilities = $this->resolveAbilities($user);

        if ($abilities instanceof ResourceAbilitiesResolver) {
            return $abilities->resolve($user);
        }

        return $abilities;
    }

    protected function abilityResolver(): ResourceAbilitiesResolver
    {
        return ResourceAbilitiesResolver::make();
    }
}
