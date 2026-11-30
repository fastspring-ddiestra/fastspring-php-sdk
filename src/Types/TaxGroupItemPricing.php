<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Pricing container for overrides and virtual/non-catalog items.
 */
class TaxGroupItemPricing extends JsonSerializableType
{
    /**
     * @var ?float $price Unit price in the group currency. Required for non-catalog products.
     */
    #[JsonProperty('price')]
    public ?float $price;

    /**
     * @param array{
     *   price?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->price = $values['price'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
