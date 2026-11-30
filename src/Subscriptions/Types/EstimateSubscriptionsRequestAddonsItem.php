<?php

namespace DFS\Subscriptions\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class EstimateSubscriptionsRequestAddonsItem extends JsonSerializableType
{
    /**
     * @var ?string $product Product identifier for the add-on.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?int $quantity Quantity of the add-on.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?EstimateSubscriptionsRequestAddonsItemPricing $pricing Price override or discount for the add-on.
     */
    #[JsonProperty('pricing')]
    public ?EstimateSubscriptionsRequestAddonsItemPricing $pricing;

    /**
     * @param array{
     *   product?: ?string,
     *   quantity?: ?int,
     *   pricing?: ?EstimateSubscriptionsRequestAddonsItemPricing,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->product = $values['product'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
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
