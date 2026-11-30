<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class AuthenticateAccountError400Error extends JsonSerializableType
{
    /**
     * @var ?string $account A message describing the error.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @param array{
     *   account?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->account = $values['account'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
