<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class AuthenticateAccountError extends JsonSerializableType
{
    /**
     * @var ?array<AuthenticateAccountError400> $accounts
     */
    #[JsonProperty('accounts'), ArrayType([AuthenticateAccountError400::class])]
    public ?array $accounts;

    /**
     * @param array{
     *   accounts?: ?array<AuthenticateAccountError400>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->accounts = $values['accounts'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
