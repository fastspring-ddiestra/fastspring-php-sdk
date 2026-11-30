<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Active date range for the coupon. When omitted, the coupon has no
 * date restrictions. Returns `{}` in GET responses when not configured.
 *
 * Accepted date formats for both `start` and `end`:
 * - ISO 8601: `2026-06-01T00:00:00Z`
 * - Date only: `2026-06-01`
 * - Date and time: `2026-06-01 00:00`
 *
 * Validation rules:
 * - `start` must not be a past date.
 * - `end` must not be a past date.
 * - `end` must be after `start`.
 */
class Availability extends JsonSerializableType
{
    /**
     * @var ?string $start Start date and time for coupon validity.
     */
    #[JsonProperty('start')]
    public ?string $start;

    /**
     * @var ?string $end End date and time for coupon validity. Must be in the future and after `start`.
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
