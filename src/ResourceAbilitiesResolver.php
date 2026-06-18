<?php

declare(strict_types=1);

namespace Ayd\Authorize;

use Ayd\ApiResponseBase\Contracts\AbilitiesResolver;

class ResourceAbilitiesResolver implements AbilitiesResolver
{
    public function __construct(private array $abilities = []) {}

    public static function make(array $abilities = []): self
    {
        return new self($abilities);
    }

    /**
     * @param array<string, bool> $abilities
     */
    public static function fromBooleanMap(array $abilities): self
    {
        return array_reduce(
            array_keys($abilities),
            fn(self $resolver, string $action): self => $resolver->action(
                $action,
                $abilities[$action],
            ),
            self::make(),
        );
    }

    public function allow(string $action, ?string $reason = null): self
    {
        return $this->action($action, AbilityDecision::allow($reason));
    }

    public function deny(string $action, ?string $reason = null): self
    {
        return $this->action($action, AbilityDecision::deny($reason));
    }

    /**
     * @param bool|array{allowed?: bool, reason?: string, fields?: array<string, mixed>}|AbilityDecision $decision
     */
    public function action(
        string $action,
        bool|array|AbilityDecision $decision,
    ): self {
        $clone = clone $this;
        $clone->abilities[$action] = AbilityDecision::from(
            $decision,
        )->toArray();

        return $clone;
    }

    /**
     * @param array<int|string, string|bool|array{allowed?: bool, reason?: string}|AbilityDecision> $fields
     * @param bool|array{allowed?: bool, reason?: string}|AbilityDecision $default
     * @param bool|array{allowed?: bool, reason?: string}|AbilityDecision|null $actionDecision
     */
    public function fields(
        string $action,
        array $fields,
        bool|array|AbilityDecision $default = false,
        bool|array|AbilityDecision|null $actionDecision = null,
    ): self {
        $fieldDecisions = [
            "*" => AbilityDecision::from($default)->toArray(),
        ];

        foreach ($fields as $field => $decision) {
            if (is_int($field)) {
                $field = (string) $decision;
                $decision = true;
            }

            $fieldDecisions[(string) $field] = AbilityDecision::from(
                $decision,
            )->toArray();
        }

        return $this->action(
            $action,
            AbilityDecision::from($actionDecision ?? true)->withFields(
                $fieldDecisions,
            ),
        );
    }

    public function merge(array|self $abilities): self
    {
        $clone = clone $this;
        $clone->abilities = array_replace_recursive(
            $clone->abilities,
            $abilities instanceof self ? $abilities->resolve() : $abilities,
        );

        return $clone;
    }

    public function resolve(mixed $user = null): array
    {
        return $this->abilities;
    }
}
