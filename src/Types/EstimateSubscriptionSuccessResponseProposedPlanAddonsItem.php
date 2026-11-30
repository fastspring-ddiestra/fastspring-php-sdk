<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class EstimateSubscriptionSuccessResponseProposedPlanAddonsItem extends JsonSerializableType
{
    /**
     * @var ?string $product The product path of the add-on.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?int $quantity The quantity of the add-on.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?EstimateSubscriptionSuccessResponseProposedPlanAddonsItemPricing $pricing Pricing details of the add-on.
     */
    #[JsonProperty('pricing')]
    public ?EstimateSubscriptionSuccessResponseProposedPlanAddonsItemPricing $pricing;

    /**
     * @param array{
     *   product?: ?string,
     *   quantity?: ?int,
     *   pricing?: ?EstimateSubscriptionSuccessResponseProposedPlanAddonsItemPricing,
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
