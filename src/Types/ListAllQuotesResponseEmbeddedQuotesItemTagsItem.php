<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * A custom key-value pair for tagging.
 */
class ListAllQuotesResponseEmbeddedQuotesItemTagsItem extends JsonSerializableType
{
    /**
     * @var ?string $key The tag key or name.
     */
    #[JsonProperty('key')]
    public ?string $key;

    /**
     * @var ?string $value The tag value associated with this key.
     */
    #[JsonProperty('value')]
    public ?string $value;

    /**
     * @param array{
     *   key?: ?string,
     *   value?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->key = $values['key'] ?? null;
        $this->value = $values['value'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
