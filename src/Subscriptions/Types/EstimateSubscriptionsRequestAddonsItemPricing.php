<?php

namespace DFS\Subscriptions\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Types\DiscountSubscription;

/**
 * Price override or discount for the add-on.
 */
class EstimateSubscriptionsRequestAddonsItemPricing extends JsonSerializableType
{
    /**
     * @var ?EstimateSubscriptionsRequestAddonsItemPricingPrice $price Per-currency price map for the add-on.
     */
    #[JsonProperty('price')]
    public ?EstimateSubscriptionsRequestAddonsItemPricingPrice $price;

    /**
     * @var ?DiscountSubscription $discount
     */
    #[JsonProperty('discount')]
    public ?DiscountSubscription $discount;

    /**
     * @param array{
     *   price?: ?EstimateSubscriptionsRequestAddonsItemPricingPrice,
     *   discount?: ?DiscountSubscription,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->price = $values['price'] ?? null;
        $this->discount = $values['discount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
