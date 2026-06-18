<?php

declare(strict_types=1);

namespace Ayd\Authorize;

use Ayd\Authorize\Contracts\HasResourceAbilities as HasResourceAbilitiesContract;

final class ResourceAbilities
{
    public static function resolve(mixed $resource, mixed $user = null): array
    {
        if (
            $resource instanceof HasResourceAbilitiesContract &&
            method_exists($resource, "abilities")
        ) {
            return $resource->abilities($user);
        }

        if ($resource instanceof HasResourceAbilitiesContract) {
            $abilities = $resource->resolveAbilities($user);

            return $abilities instanceof ResourceAbilitiesResolver
                ? $abilities->resolve($user)
                : $abilities;
        }

        if (is_object($resource) && method_exists($resource, "abilities")) {
            return $resource->abilities($user);
        }

        if (
            is_object($resource) &&
            method_exists($resource, "resolveAbilities")
        ) {
            $abilities = $resource->resolveAbilities($user);

            return $abilities instanceof ResourceAbilitiesResolver
                ? $abilities->resolve($user)
                : (array) $abilities;
        }

        return [];
    }
}
