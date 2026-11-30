<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Pricing details for the product in different regions.
 */
class GetAllProductPriceSuccessResponseProductsItemPricing extends JsonSerializableType
{
    /**
     * @var ?GetAllProductPriceSuccessResponseProductsItemPricingUs $us Pricing details for the US region.
     */
    #[JsonProperty('US')]
    public ?GetAllProductPriceSuccessResponseProductsItemPricingUs $us;

    /**
     * @param array{
     *   us?: ?GetAllProductPriceSuccessResponseProductsItemPricingUs,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->us = $values['us'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
