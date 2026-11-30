<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * One-time setup fee details.
 */
class GetProductsByPthProductsItemPricingSetupFee extends JsonSerializableType
{
    /**
     * @var ?GetProductsByPthProductsItemPricingSetupFeePrice $price The price of the setup fee in different currencies.
     */
    #[JsonProperty('price')]
    public ?GetProductsByPthProductsItemPricingSetupFeePrice $price;

    /**
     * @var ?GetProductsByPthProductsItemPricingSetupFeeTitle $title Title for the setup fee.
     */
    #[JsonProperty('title')]
    public ?GetProductsByPthProductsItemPricingSetupFeeTitle $title;

    /**
     * @param array{
     *   price?: ?GetProductsByPthProductsItemPricingSetupFeePrice,
     *   title?: ?GetProductsByPthProductsItemPricingSetupFeeTitle,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->price = $values['price'] ?? null;
        $this->title = $values['title'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
