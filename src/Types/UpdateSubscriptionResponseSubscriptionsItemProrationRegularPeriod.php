<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Details about the regular billing period.
 */
class UpdateSubscriptionResponseSubscriptionsItemProrationRegularPeriod extends JsonSerializableType
{
    /**
     * @var ?string $unit Time unit for the billing period.
     */
    #[JsonProperty('unit')]
    public ?string $unit;

    /**
     * @var ?int $unitCount Number of units in the billing period.
     */
    #[JsonProperty('unitCount')]
    public ?int $unitCount;

    /**
     * @param array{
     *   unit?: ?string,
     *   unitCount?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->unit = $values['unit'] ?? null;
        $this->unitCount = $values['unitCount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
