<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Discount applied to a subscription.
 */
class DiscountApplied extends JsonSerializableType
{
    /**
     * @var ?string $discountType Type of discount (e.g., "VOLUME_PERCENT_OFF").
     */
    #[JsonProperty('discountType')]
    public ?string $discountType;

    /**
     * @var ?int $discountDuration How long (in intervals) this discount is valid.
     */
    #[JsonProperty('discountDuration')]
    public ?int $discountDuration;

    /**
     * @var ?string $discountPath Path or identifier for this discount.
     */
    #[JsonProperty('discountPath')]
    public ?string $discountPath;

    /**
     * @var ?float $discountUnitAmount Discount amount per unit in base currency.
     */
    #[JsonProperty('discountUnitAmount')]
    public ?float $discountUnitAmount;

    /**
     * @var ?float $discountPercent Discount percentage applied.
     */
    #[JsonProperty('discountPercent')]
    public ?float $discountPercent;

    /**
     * @param array{
     *   discountType?: ?string,
     *   discountDuration?: ?int,
     *   discountPath?: ?string,
     *   discountUnitAmount?: ?float,
     *   discountPercent?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->discountType = $values['discountType'] ?? null;
        $this->discountDuration = $values['discountDuration'] ?? null;
        $this->discountPath = $values['discountPath'] ?? null;
        $this->discountUnitAmount = $values['discountUnitAmount'] ?? null;
        $this->discountPercent = $values['discountPercent'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
