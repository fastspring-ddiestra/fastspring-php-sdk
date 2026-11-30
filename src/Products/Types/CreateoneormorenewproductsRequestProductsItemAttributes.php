<?php

namespace DFS\Products\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Additional custom attributes for the product, represented as key-value pairs.
 */
class CreateoneormorenewproductsRequestProductsItemAttributes extends JsonSerializableType
{
    /**
     * @var ?string $color The color of the product.
     */
    #[JsonProperty('color')]
    public ?string $color;

    /**
     * @var ?string $storage The storage capacity of the product (e.g., "256GB", "1TB").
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
