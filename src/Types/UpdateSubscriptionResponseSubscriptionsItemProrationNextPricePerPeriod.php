<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Pricing details for the next billing period.
 */
class UpdateSubscriptionResponseSubscriptionsItemProrationNextPricePerPeriod extends JsonSerializableType
{
    /**
     * @var ?float $amount The price amount for the next period.
     */
    #[JsonProperty('amount')]
    public ?float $amount;

    /**
     * @var ?UpdateSubscriptionResponseSubscriptionsItemProrationNextPricePerPeriodPeriod $period The period details for the price.
     */
    #[JsonProperty('period')]
    public ?UpdateSubscriptionResponseSubscriptionsItemProrationNextPricePerPeriodPeriod $period;

    /**
     * @param array{
     *   amount?: ?float,
     *   period?: ?UpdateSubscriptionResponseSubscriptionsItemProrationNextPricePerPeriodPeriod,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->amount = $values['amount'] ?? null;
        $this->period = $values['period'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
