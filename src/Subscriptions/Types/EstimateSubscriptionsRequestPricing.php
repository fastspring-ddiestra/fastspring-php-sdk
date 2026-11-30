<?php

namespace DFS\Subscriptions\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Pricing details for the subscription.
 */
class EstimateSubscriptionsRequestPricing extends JsonSerializableType
{
    /**
     * @var ?EstimateSubscriptionsRequestPricingPrice $price Per-currency price map for the subscription.
     */
    #[JsonProperty('price')]
    public ?EstimateSubscriptionsRequestPricingPrice $price;

    /**
     * @param array{
     *   price?: ?EstimateSubscriptionsRequestPricingPrice,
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
