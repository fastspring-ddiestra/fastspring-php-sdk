<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Applied tax details for the item.
 */
class TaxDetail extends JsonSerializableType
{
    /**
     * @var ?string $jurisdiction Jurisdiction used to determine the rate (e.g., country or state).
     */
    #[JsonProperty('jurisdiction')]
    public ?string $jurisdiction;

    /**
     * @var ?string $taxCode Tax category code used when calculating the rule.
     */
    #[JsonProperty('taxCode')]
    public ?string $taxCode;

    /**
     * @var ?string $taxType Type of tax applied.
     */
    #[JsonProperty('taxType')]
    public ?string $taxType;

    /**
     * @var ?float $taxRate Decimal tax rate applied.
     */
    #[JsonProperty('taxRate')]
    public ?float $taxRate;

    /**
     * @var ?float $taxPercent Percentage tax rate applied.
     */
    #[JsonProperty('taxPercent')]
    public ?float $taxPercent;

    /**
     * @var ?float $taxPrice Calculated tax amount.
     */
    #[JsonProperty('taxPrice')]
    public ?float $taxPrice;

    /**
     * @var ?string $taxPriceDisplay Localized display string for the tax amount.
     */
    #[JsonProperty('taxPriceDisplay')]
    public ?string $taxPriceDisplay;

    /**
     * @param array{
     *   jurisdiction?: ?string,
     *   taxCode?: ?string,
     *   taxType?: ?string,
     *   taxRate?: ?float,
     *   taxPercent?: ?float,
     *   taxPrice?: ?float,
     *   taxPriceDisplay?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->jurisdiction = $values['jurisdiction'] ?? null;
        $this->taxCode = $values['taxCode'] ?? null;
        $this->taxType = $values['taxType'] ?? null;
        $this->taxRate = $values['taxRate'] ?? null;
        $this->taxPercent = $values['taxPercent'] ?? null;
        $this->taxPrice = $values['taxPrice'] ?? null;
        $this->taxPriceDisplay = $values['taxPriceDisplay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
