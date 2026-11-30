<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Additional attributes of the product.
 */
class SubscriptionEntriesResponseItemOrderItemsItemAttributes extends JsonSerializableType
{
    /**
     * @var ?string $color Color of the product.
     */
    #[JsonProperty('color')]
    public ?string $color;

    /**
     * @var ?string $storage Storage capacity of the product.
     */
    #[JsonProperty('storage')]
    public ?string $storage;

    /**
     * @param array{
     *   color?: ?string,
     *   storage?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->color = $values['color'] ?? null;
        $this->storage = $values['storage'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
