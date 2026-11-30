<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Pricing details of the add-on.
 */
class EstimateSubscriptionSuccessResponseCurrentPlanAddonsItemPricing extends JsonSerializableType
{
    /**
     * @var ?EstimateSubscriptionSuccessResponseCurrentPlanAddonsItemPricingPrice $price Price of the add-on by currency.
     */
    #[JsonProperty('price')]
    public ?EstimateSubscriptionSuccessResponseCurrentPlanAddonsItemPricingPrice $price;

    /**
     * @param array{
     *   price?: ?EstimateSubscriptionSuccessResponseCurrentPlanAddonsItemPricingPrice,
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
