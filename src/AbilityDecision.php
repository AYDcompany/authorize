<?php

declare(strict_types=1);

namespace Ayd\Authorize;

final class AbilityDecision
{
    /**
     * @param array<string, array{allowed: bool, reason?: string}>|null $fields
     */
    public function __construct(
        private readonly bool $allowed,
        private readonly ?string $reason = null,
        private readonly ?array $fields = null,
    ) {}

    public static function allow(?string $reason = null): self
    {
        return new self(true, $reason);
    }

    public static function deny(?string $reason = null): self
    {
        return new self(false, $reason);
    }

    /**
     * @param bool|array{allowed?: bool, reason?: string, fields?: array<string, mixed>}|self $decision
     */
    public static function from(bool|array|self $decision): self
    {
        if ($decision instanceof self) {
            return $decision;
        }

        if (is_bool($decision)) {
            return new self($decision);
        }

        return new self(
            allowed: (bool) ($decision["allowed"] ?? false),
            reason: $decision["reason"] ?? null,
            fields: isset($decision["fields"]) && is_array($decision["fields"])
                ? self::normalizeFields($decision["fields"])
                : null,
        );
    }

    /**
     * @param array<string, bool|array{allowed?: bool, reason?: string}|self> $fields
     */
    public function withFields(array $fields): self
    {
        return new self(
            $this->allowed,
            $this->reason,
            self::normalizeFields($fields),
        );
    }

    /**
     * @return array{allowed: bool, reason?: string, fields?: array<string, array{allowed: bool, reason?: string}>}
     */
    public function toArray(): array
    {
        $decision = ["allowed" => $this->allowed];

        if ($this->reason !== null) {
            $decision["reason"] = $this->reason;
        }

        if ($this->fields !== null) {
            $decision["fields"] = $this->fields;
        }

        return $decision;
    }

    /**
     * @param array<string, bool|array{allowed?: bool, reason?: string}|self> $fields
     * @return array<string, array{allowed: bool, reason?: string}>
     */
    private static function normalizeFields(array $fields): array
    {
        $normalized = [];

        foreach ($fields as $field => $decision) {
            $normalized[(string) $field] = self::from($decision)->toArray();
        }

        return $normalized;
    }
}
