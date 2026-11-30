<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Discount amounts broken down by type.
 */
class EstimateSubscriptionSuccessResponseDiscountTotals extends JsonSerializableType
{
    /**
     * @var ?float $productLevelDiscountTotal Total discount from product-level pricing rules.
     */
    #[JsonProperty('productLevelDiscountTotal')]
    public ?float $productLevelDiscountTotal;

    /**
     * @var ?string $productLevelDiscountTotalDisplay Human-readable product-level discount total.
     */
    #[JsonProperty('productLevelDiscountTotalDisplay')]
    public ?string $productLevelDiscountTotalDisplay;

    /**
     * @var ?float $couponLevelDiscountTotal Total discount from applied coupon codes.
     */
    #[JsonProperty('couponLevelDiscountTotal')]
    public ?float $couponLevelDiscountTotal;

    /**
     * @var ?string $couponLevelDiscountTotalDisplay Human-readable coupon-level discount total.
     */
    #[JsonProperty('couponLevelDiscountTotalDisplay')]
    public ?string $couponLevelDiscountTotalDisplay;

    /**
     * @param array{
     *   productLevelDiscountTotal?: ?float,
     *   productLevelDiscountTotalDisplay?: ?string,
     *   couponLevelDiscountTotal?: ?float,
     *   couponLevelDiscountTotalDisplay?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->productLevelDiscountTotal = $values['productLevelDiscountTotal'] ?? null;
        $this->productLevelDiscountTotalDisplay = $values['productLevelDiscountTotalDisplay'] ?? null;
        $this->couponLevelDiscountTotal = $values['couponLevelDiscountTotal'] ?? null;
        $this->couponLevelDiscountTotalDisplay = $values['couponLevelDiscountTotalDisplay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
