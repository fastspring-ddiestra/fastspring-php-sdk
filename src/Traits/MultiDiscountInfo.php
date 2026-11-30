<?php

namespace DFS\Traits;

use DFS\Types\MultiDiscountTier;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * @property ?bool $hasMultipleDiscounts
 * @property ?array<MultiDiscountTier> $discounts
 */
trait MultiDiscountInfo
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
}
