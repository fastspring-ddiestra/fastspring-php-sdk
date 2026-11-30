<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class UpdateOrderTagsError400NotValidOrdersItemError extends JsonSerializableType
{
    /**
     * @var ?string $itemsProductPath A message describing the error.
     */
    #[JsonProperty('items.product-path')]
    public ?string $itemsProductPath;

    /**
     * @param array{
     *   itemsProductPath?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->itemsProductPath = $values['itemsProductPath'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
