<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Successful per-item preview result.
 */
class TaxResultItemSuccess extends JsonSerializableType
{
    /**
     * @var ?string $productPath Product identifier/path provided in the request.
     */
    #[JsonProperty('productPath')]
    public ?string $productPath;

    /**
     * @var ?float $listPrice Item price excluding tax when priceMode is GROSS (or base price used to compute tax).
     */
    #[JsonProperty('listPrice')]
    public ?float $listPrice;

    /**
     * @var ?string $listPriceDisplay Localized display string for the list price.
     */
    #[JsonProperty('listPriceDisplay')]
    public ?string $listPriceDisplay;

    /**
     * @var ?TaxDetail $tax
     */
    #[JsonProperty('tax')]
    public ?TaxDetail $tax;

    /**
     * @var ?ProductTotal $productTotal
     */
    #[JsonProperty('productTotal')]
    public ?ProductTotal $productTotal;

    /**
     * @param array{
     *   productPath?: ?string,
     *   listPrice?: ?float,
     *   listPriceDisplay?: ?string,
     *   tax?: ?TaxDetail,
     *   productTotal?: ?ProductTotal,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->productPath = $values['productPath'] ?? null;
        $this->listPrice = $values['listPrice'] ?? null;
        $this->listPriceDisplay = $values['listPriceDisplay'] ?? null;
        $this->tax = $values['tax'] ?? null;
        $this->productTotal = $values['productTotal'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
