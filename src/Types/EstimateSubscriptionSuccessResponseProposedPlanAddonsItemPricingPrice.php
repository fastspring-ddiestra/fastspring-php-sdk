<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Price of the add-on by currency.
 */
class EstimateSubscriptionSuccessResponseProposedPlanAddonsItemPricingPrice extends JsonSerializableType
{
    /**
     * @var ?float $usd Price of the add-on in USD.
     */
    #[JsonProperty('USD')]
    public ?float $usd;

    /**
     * @param array{
     *   usd?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->usd = $values['usd'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
