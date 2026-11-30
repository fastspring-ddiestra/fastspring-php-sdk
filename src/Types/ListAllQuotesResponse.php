<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class ListAllQuotesResponse extends JsonSerializableType
{
    /**
     * @var ?ListAllQuotesResponseEmbedded $embedded Embedded wrapper containing the quotes array.
     */
    #[JsonProperty('_embedded')]
    public ?ListAllQuotesResponseEmbedded $embedded;

    /**
     * @param array{
     *   embedded?: ?ListAllQuotesResponseEmbedded,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->embedded = $values['embedded'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
