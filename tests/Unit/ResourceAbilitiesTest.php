<?php

declare(strict_types=1);

namespace InfCompany\Authorize\Tests\Unit;

use InfCompany\Authorize\Concerns\HasResourceAbilities;
use InfCompany\Authorize\Contracts\HasResourceAbilities as HasResourceAbilitiesContract;
use InfCompany\Authorize\ResourceAbilities;
use InfCompany\Authorize\ResourceAbilitiesResolver;
use PHPUnit\Framework\TestCase;

class ResourceAbilitiesTest extends TestCase
{
    public function test_it_resolves_abilities_from_models_using_the_trait(): void
    {
        $resource = new class implements HasResourceAbilitiesContract {
            use HasResourceAbilities;

            public function resolveAbilities(mixed $user = null): array|ResourceAbilitiesResolver
            {
                return $this->abilityResolver()
                    ->allow('detail')
                    ->fields('update', ['title']);
            }
        };

        $abilities = ResourceAbilities::resolve($resource, (object) ['id' => 1]);

        self::assertTrue($abilities['detail']['allowed']);
        self::assertTrue($abilities['update']['fields']['title']['allowed']);
        self::assertFalse($abilities['update']['fields']['*']['allowed']);
    }
}
