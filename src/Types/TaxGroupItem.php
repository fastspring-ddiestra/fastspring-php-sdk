<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class TaxGroupItem extends JsonSerializableType
{
    /**
     * @var string $product Product identifier (may be a catalog path or a virtual/non-catalog name).
     */
    #[JsonProperty('product')]
    public string $product;

    /**
     * @var ?TaxGroupItemPricing $pricing Pricing container for overrides and virtual/non-catalog items.
     */
    #[JsonProperty('pricing')]
    public ?TaxGroupItemPricing $pricing;

    /**
     * @param array{
     *   product: string,
     *   pricing?: ?TaxGroupItemPricing,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->product = $values['product'];
        $this->pricing = $values['pricing'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
