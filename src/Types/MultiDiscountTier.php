<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * A single discount tier within a multi-tier configuration.
 */
class MultiDiscountTier extends JsonSerializableType
{
    /**
     * @var ?value-of<MultiDiscountTierType> $type Discount type for this tier.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?float $percent Percentage amount for this tier. Required when `type` is `percent`. Decimal values are accepted.
     */
    #[JsonProperty('percent')]
    public ?float $percent;

    /**
     * @var ?MultiDiscountTierAmount $amount Per-currency flat discount amounts for this tier. Required when `type` is `flat`.
     */
    #[JsonProperty('amount')]
    public ?MultiDiscountTierAmount $amount;

    /**
     * @var ?array<string> $products Product path identifiers this tier applies to. Omit to apply this tier to all products. At most one tier per coupon may omit this field.
     */
    #[JsonProperty('products'), ArrayType(['string'])]
    public ?array $products;

    /**
     * @var ?int $discountPeriodCount Number of billing periods this tier's discount applies to.
     */
    #[JsonProperty('discountPeriodCount')]
    public ?int $discountPeriodCount;

    /**
     * @var ?bool $applyDiscountImmediately Applies this tier's discount starting in the first billing period rather than the next renewal period.
     */
    #[JsonProperty('applyDiscountImmediately')]
    public ?bool $applyDiscountImmediately;

    /**
     * @param array{
     *   type?: ?value-of<MultiDiscountTierType>,
     *   percent?: ?float,
     *   amount?: ?MultiDiscountTierAmount,
     *   products?: ?array<string>,
     *   discountPeriodCount?: ?int,
     *   applyDiscountImmediately?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->percent = $values['percent'] ?? null;
        $this->amount = $values['amount'] ?? null;
        $this->products = $values['products'] ?? null;
        $this->discountPeriodCount = $values['discountPeriodCount'] ?? null;
        $this->applyDiscountImmediately = $values['applyDiscountImmediately'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
