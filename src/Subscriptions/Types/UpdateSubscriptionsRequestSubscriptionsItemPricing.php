<?php

namespace DFS\Subscriptions\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Types\DiscountSubscription;

/**
 * Pricing and discount details for the subscription.
 */
class UpdateSubscriptionsRequestSubscriptionsItemPricing extends JsonSerializableType
{
    /**
     * @var ?UpdateSubscriptionsRequestSubscriptionsItemPricingPrice $price Base price for the subscription in various currencies.
     */
    #[JsonProperty('price')]
    public ?UpdateSubscriptionsRequestSubscriptionsItemPricingPrice $price;

    /**
     * @var ?DiscountSubscription $discount
     */
    #[JsonProperty('discount')]
    public ?DiscountSubscription $discount;

    /**
     * @param array{
     *   price?: ?UpdateSubscriptionsRequestSubscriptionsItemPricingPrice,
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
