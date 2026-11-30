<?php

namespace DFS\Subscriptions\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Pricing details for the add-on.
 */
class UpdateSubscriptionsRequestSubscriptionsItemAddonsItemPricing extends JsonSerializableType
{
    /**
     * @var ?UpdateSubscriptionsRequestSubscriptionsItemAddonsItemPricingPrice $price Price for the add-on in various currencies.
     */
    #[JsonProperty('price')]
    public ?UpdateSubscriptionsRequestSubscriptionsItemAddonsItemPricingPrice $price;

    /**
     * @param array{
     *   price?: ?UpdateSubscriptionsRequestSubscriptionsItemAddonsItemPricingPrice,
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
