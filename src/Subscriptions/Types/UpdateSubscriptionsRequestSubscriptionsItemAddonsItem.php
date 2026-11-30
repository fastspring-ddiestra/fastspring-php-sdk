<?php

namespace DFS\Subscriptions\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class UpdateSubscriptionsRequestSubscriptionsItemAddonsItem extends JsonSerializableType
{
    /**
     * @var ?string $product Add-on product path.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?int $quantity Quantity of the add-on product. Set to 0 to remove the add-on.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?UpdateSubscriptionsRequestSubscriptionsItemAddonsItemPricing $pricing Pricing details for the add-on.
     */
    #[JsonProperty('pricing')]
    public ?UpdateSubscriptionsRequestSubscriptionsItemAddonsItemPricing $pricing;

    /**
     * @param array{
     *   product?: ?string,
     *   quantity?: ?int,
     *   pricing?: ?UpdateSubscriptionsRequestSubscriptionsItemAddonsItemPricing,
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
