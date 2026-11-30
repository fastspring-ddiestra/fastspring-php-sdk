<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * The period details for the price.
 */
class UpdateSubscriptionResponseSubscriptionsItemProrationPreviousPricePerPeriodPeriod extends JsonSerializableType
{
    /**
     * @var ?int $count The number of periods.
     */
    #[JsonProperty('count')]
    public ?int $count;

    /**
     * @var ?string $unit The unit of time for the period.
     */
    #[JsonProperty('unit')]
    public ?string $unit;

    /**
     * @param array{
     *   count?: ?int,
     *   unit?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->count = $values['count'] ?? null;
        $this->unit = $values['unit'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
