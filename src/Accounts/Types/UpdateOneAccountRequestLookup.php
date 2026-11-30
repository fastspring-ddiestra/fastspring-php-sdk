<?php

namespace DFS\Accounts\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class UpdateOneAccountRequestLookup extends JsonSerializableType
{
    /**
     * @var ?string $custom A custom lookup key used to retrieve account details dynamically from a static string. The string length must be greater than or equal to 4.
     */
    #[JsonProperty('custom')]
    public ?string $custom;

    /**
     * @param array{
     *   custom?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->custom = $values['custom'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
