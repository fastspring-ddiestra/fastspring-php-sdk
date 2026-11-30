<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Pricing details for the previous billing period.
 */
class UpdateSubscriptionResponseSubscriptionsItemProrationPreviousPricePerPeriod extends JsonSerializableType
{
    /**
     * @var ?float $amount The price amount for the previous period.
     */
    #[JsonProperty('amount')]
    public ?float $amount;

    /**
     * @var ?UpdateSubscriptionResponseSubscriptionsItemProrationPreviousPricePerPeriodPeriod $period The period details for the price.
     */
    #[JsonProperty('period')]
    public ?UpdateSubscriptionResponseSubscriptionsItemProrationPreviousPricePerPeriodPeriod $period;

    /**
     * @param array{
     *   amount?: ?float,
     *   period?: ?UpdateSubscriptionResponseSubscriptionsItemProrationPreviousPricePerPeriodPeriod,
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
