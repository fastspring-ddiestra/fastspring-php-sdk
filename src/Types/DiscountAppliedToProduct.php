<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Discount applied for buying 5 items.
 */
class DiscountAppliedToProduct extends JsonSerializableType
{
    /**
     * @var ?float $discountPercent The discount percentage.
     */
    #[JsonProperty('discountPercent')]
    public ?float $discountPercent;

    /**
     * @var ?float $discountValue The discount value.
     */
    #[JsonProperty('discountValue')]
    public ?float $discountValue;

    /**
     * @var ?string $discountValueDisplay The display format for the discount.
     */
    #[JsonProperty('discountValueDisplay')]
    public ?string $discountValueDisplay;

    /**
     * @var ?float $unitPrice The price per unit after the discount.
     */
    #[JsonProperty('unitPrice')]
    public ?float $unitPrice;

    /**
     * @var ?string $unitPriceDisplay The display format for the unit price.
     */
    #[JsonProperty('unitPriceDisplay')]
    public ?string $unitPriceDisplay;

    /**
     * @param array{
     *   discountPercent?: ?float,
     *   discountValue?: ?float,
     *   discountValueDisplay?: ?string,
     *   unitPrice?: ?float,
     *   unitPriceDisplay?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->discountPercent = $values['discountPercent'] ?? null;
        $this->discountValue = $values['discountValue'] ?? null;
        $this->discountValueDisplay = $values['discountValueDisplay'] ?? null;
        $this->unitPrice = $values['unitPrice'] ?? null;
        $this->unitPriceDisplay = $values['unitPriceDisplay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
