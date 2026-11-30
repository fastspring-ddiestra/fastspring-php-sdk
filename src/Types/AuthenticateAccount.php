<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class AuthenticateAccount extends JsonSerializableType
{
    /**
     * @var ?array<RetrieveAuthenticateAccount> $accounts
     */
    #[JsonProperty('accounts'), ArrayType([RetrieveAuthenticateAccount::class])]
    public ?array $accounts;

    /**
     * @param array{
     *   accounts?: ?array<RetrieveAuthenticateAccount>,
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
