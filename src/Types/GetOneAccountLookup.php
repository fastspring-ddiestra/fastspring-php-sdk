<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetOneAccountLookup extends JsonSerializableType
{
    /**
     * @var ?string $global A global lookup key used to retrieve account details dynamically from a static string.
     */
    #[JsonProperty('global')]
    public ?string $global;

    /**
     * @var ?string $custom A custom lookup key used to retrieve account details dynamically from a static string.
     */
    #[JsonProperty('custom')]
    public ?string $custom;

    /**
     * @param array{
     *   global?: ?string,
     *   custom?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->global = $values['global'] ?? null;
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
