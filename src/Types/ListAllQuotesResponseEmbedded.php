<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Embedded wrapper containing the quotes array.
 */
class ListAllQuotesResponseEmbedded extends JsonSerializableType
{
    /**
     * @var ?array<ListAllQuotesResponseEmbeddedQuotesItem> $quotes Array of quote objects.
     */
    #[JsonProperty('quotes'), ArrayType([ListAllQuotesResponseEmbeddedQuotesItem::class])]
    public ?array $quotes;

    /**
     * @param array{
     *   quotes?: ?array<ListAllQuotesResponseEmbeddedQuotesItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->quotes = $values['quotes'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
