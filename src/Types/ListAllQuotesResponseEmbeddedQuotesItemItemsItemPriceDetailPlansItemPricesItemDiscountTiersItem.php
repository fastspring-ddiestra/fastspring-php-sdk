<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetailPlansItemPricesItemDiscountTiersItem extends JsonSerializableType
{
    /**
     * @var ?int $min Minimum quantity for this tier.
     */
    #[JsonProperty('min')]
    public ?int $min;

    /**
     * @var ?float $withTaxUnitNetPrice Unit net price with tax in this tier.
     */
    #[JsonProperty('withTaxUnitNetPrice')]
    public ?float $withTaxUnitNetPrice;

    /**
     * @var ?float $withoutTaxUnitNetPrice Unit net price without tax for this tier.
     */
    #[JsonProperty('withoutTaxUnitNetPrice')]
    public ?float $withoutTaxUnitNetPrice;

    /**
     * @var ?float $withoutTaxUnitDiscountAmount Per-unit discount amount without tax.
     */
    #[JsonProperty('withoutTaxUnitDiscountAmount')]
    public ?float $withoutTaxUnitDiscountAmount;

    /**
     * @var ?float $withTaxUnitDiscountAmount Per-unit discount amount with tax included.
     */
    #[JsonProperty('withTaxUnitDiscountAmount')]
    public ?float $withTaxUnitDiscountAmount;

    /**
     * @var ?float $discountPercent Discount percentage for this tier.
     */
    #[JsonProperty('discountPercent')]
    public ?float $discountPercent;

    /**
     * @var ?string $type Discount type (e.g., VOLUME_PERCENT_OFF).
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @param array{
     *   min?: ?int,
     *   withTaxUnitNetPrice?: ?float,
     *   withoutTaxUnitNetPrice?: ?float,
     *   withoutTaxUnitDiscountAmount?: ?float,
     *   withTaxUnitDiscountAmount?: ?float,
     *   discountPercent?: ?float,
     *   type?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->min = $values['min'] ?? null;
        $this->withTaxUnitNetPrice = $values['withTaxUnitNetPrice'] ?? null;
        $this->withoutTaxUnitNetPrice = $values['withoutTaxUnitNetPrice'] ?? null;
        $this->withoutTaxUnitDiscountAmount = $values['withoutTaxUnitDiscountAmount'] ?? null;
        $this->withTaxUnitDiscountAmount = $values['withTaxUnitDiscountAmount'] ?? null;
        $this->discountPercent = $values['discountPercent'] ?? null;
        $this->type = $values['type'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
