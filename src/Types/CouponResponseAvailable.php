<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Active date range for the coupon. Returns `{}` when no date restrictions are configured.
 */
class CouponResponseAvailable extends JsonSerializableType
{
    /**
     * @var ?string $start
     */
    #[JsonProperty('start')]
    public ?string $start;

    /**
     * @var ?string $end
     */
    #[JsonProperty('end')]
    public ?string $end;

    /**
     * @param array{
     *   start?: ?string,
     *   end?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->start = $values['start'] ?? null;
        $this->end = $values['end'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
