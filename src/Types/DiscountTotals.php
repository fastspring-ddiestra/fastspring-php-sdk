<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Summary of discount totals.
 */
class DiscountTotals extends JsonSerializableType
{
    /**
     * @var ?float $productLevelDiscountTotal Total product-level discounts.
     */
    #[JsonProperty('productLevelDiscountTotal')]
    public ?float $productLevelDiscountTotal;

    /**
     * @var ?string $productLevelDiscountTotalDisplay Formatted total product-level discounts.
     */
    #[JsonProperty('productLevelDiscountTotalDisplay')]
    public ?string $productLevelDiscountTotalDisplay;

    /**
     * @var ?float $couponLevelDiscountTotal Total coupon-level discounts.
     */
    #[JsonProperty('couponLevelDiscountTotal')]
    public ?float $couponLevelDiscountTotal;

    /**
     * @var ?string $couponLevelDiscountTotalDisplay Formatted total coupon-level discounts.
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
