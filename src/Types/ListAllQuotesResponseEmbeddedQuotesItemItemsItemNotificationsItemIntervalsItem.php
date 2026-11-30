<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class ListAllQuotesResponseEmbeddedQuotesItemItemsItemNotificationsItemIntervalsItem extends JsonSerializableType
{
    /**
     * @var ?string $intervalUnit Unit of interval (day, week, etc.).
     */
    #[JsonProperty('intervalUnit')]
    public ?string $intervalUnit;

    /**
     * @var ?int $intervalLength Length of each interval.
     */
    #[JsonProperty('intervalLength')]
    public ?int $intervalLength;

    /**
     * @var ?int $intervalCount Number of times to repeat, if applicable.
     */
    #[JsonProperty('intervalCount')]
    public ?int $intervalCount;

    /**
     * @param array{
     *   intervalUnit?: ?string,
     *   intervalLength?: ?int,
     *   intervalCount?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->intervalUnit = $values['intervalUnit'] ?? null;
        $this->intervalLength = $values['intervalLength'] ?? null;
        $this->intervalCount = $values['intervalCount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
