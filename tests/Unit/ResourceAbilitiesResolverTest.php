<?php

declare(strict_types=1);

namespace Ayd\Authorize\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Ayd\Authorize\ResourceAbilitiesResolver;

class ResourceAbilitiesResolverTest extends TestCase
{
    public function test_it_builds_action_and_field_decisions(): void
    {
        $abilities = ResourceAbilitiesResolver::make()
            ->allow("detail")
            ->fields("update", [
                "title",
                "quantity" => [
                    "allowed" => false,
                    "reason" => "Quantity locked",
                ],
            ])
            ->deny("delete", "Archived")
            ->resolve();

        self::assertTrue($abilities["detail"]["allowed"]);
        self::assertTrue($abilities["update"]["allowed"]);
        self::assertFalse($abilities["update"]["fields"]["*"]["allowed"]);
        self::assertTrue($abilities["update"]["fields"]["title"]["allowed"]);
        self::assertFalse(
            $abilities["update"]["fields"]["quantity"]["allowed"],
        );
        self::assertSame(
            "Quantity locked",
            $abilities["update"]["fields"]["quantity"]["reason"],
        );
        self::assertFalse($abilities["delete"]["allowed"]);
        self::assertSame("Archived", $abilities["delete"]["reason"]);
    }

    public function test_it_converts_boolean_maps_to_decisions_for_response_meta(): void
    {
        $abilities = ResourceAbilitiesResolver::fromBooleanMap([
            "create" => true,
            "delete" => false,
        ])->resolve();

        self::assertSame(["allowed" => true], $abilities["create"]);
        self::assertSame(["allowed" => false], $abilities["delete"]);
    }
}
