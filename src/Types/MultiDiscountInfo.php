<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class MultiDiscountInfo extends JsonSerializableType
{
    /**
     * @var ?bool $hasMultipleDiscounts Indicates whether this coupon uses a multi-tier discount configuration.
     */
    #[JsonProperty('hasMultipleDiscounts')]
    public ?bool $hasMultipleDiscounts;

    /**
     * @var ?array<MultiDiscountTier> $discounts Array of multi-tier discount configurations. Populated only when `hasMultipleDiscounts` is `true`.
     */
    #[JsonProperty('discounts'), ArrayType([MultiDiscountTier::class])]
    public ?array $discounts;

    /**
     * @param array{
     *   hasMultipleDiscounts?: ?bool,
     *   discounts?: ?array<MultiDiscountTier>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->hasMultipleDiscounts = $values['hasMultipleDiscounts'] ?? null;
        $this->discounts = $values['discounts'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
