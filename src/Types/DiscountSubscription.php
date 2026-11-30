<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Discount applied to the subscription.
 */
class DiscountSubscription extends JsonSerializableType
{
    /**
     * @var ?value-of<DiscountSubscriptionType> $type Type of discount (amount or percent).
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?float $amount Fixed discount amount.
     */
    #[JsonProperty('amount')]
    public ?float $amount;

    /**
     * @var ?float $percentage Percentage discount.
     */
    #[JsonProperty('percentage')]
    public ?float $percentage;

    /**
     * @var ?string $duration Duration of the discount (number of billing periods or "all" for indefinite).
     */
    #[JsonProperty('duration')]
    public ?string $duration;

    /**
     * @param array{
     *   type?: ?value-of<DiscountSubscriptionType>,
     *   amount?: ?float,
     *   percentage?: ?float,
     *   duration?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->amount = $values['amount'] ?? null;
        $this->percentage = $values['percentage'] ?? null;
        $this->duration = $values['duration'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
