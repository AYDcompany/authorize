<?php

declare(strict_types=1);

namespace Ayd\Authorize\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Ayd\Authorize\ResourceAbilities;
use Ayd\Authorize\ResourceAbilitiesResolver;
use Ayd\Authorize\Concerns\HasResourceAbilities;
use Ayd\Authorize\Contracts\HasResourceAbilities as HasResourceAbilitiesContract;

class ResourceAbilitiesTest extends TestCase
{
    public function test_it_resolves_abilities_from_models_using_the_trait(): void
    {
        $resource = new class implements HasResourceAbilitiesContract {
            use HasResourceAbilities;

            public function resolveAbilities(
                mixed $user = null,
            ): array|ResourceAbilitiesResolver {
                return $this->abilityResolver()
                    ->allow("detail")
                    ->fields("update", ["title"]);
            }
        };

        $abilities = ResourceAbilities::resolve(
            $resource,
            (object) ["id" => 1],
        );

        self::assertTrue($abilities["detail"]["allowed"]);
        self::assertTrue($abilities["update"]["fields"]["title"]["allowed"]);
        self::assertFalse($abilities["update"]["fields"]["*"]["allowed"]);
    }
}
