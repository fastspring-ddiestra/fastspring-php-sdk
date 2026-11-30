<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Pricing details of the add-on.
 */
class EstimateSubscriptionSuccessResponseProposedPlanAddonsItemPricing extends JsonSerializableType
{
    /**
     * @var ?EstimateSubscriptionSuccessResponseProposedPlanAddonsItemPricingPrice $price Price of the add-on by currency.
     */
    #[JsonProperty('price')]
    public ?EstimateSubscriptionSuccessResponseProposedPlanAddonsItemPricingPrice $price;

    /**
     * @param array{
     *   price?: ?EstimateSubscriptionSuccessResponseProposedPlanAddonsItemPricingPrice,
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
