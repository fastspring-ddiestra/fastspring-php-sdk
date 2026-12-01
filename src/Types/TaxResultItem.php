<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Per-item preview result. An item that was evaluated has `productPath`, the prices and `tax`;
 * an item that could not be evaluated has only `error`.
 */
class TaxResultItem extends JsonSerializableType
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
     * @var ?TaxResultItemError $error Error payload when previewing the item failed. Present only on items that could not be evaluated.
     */
    #[JsonProperty('error')]
    public ?TaxResultItemError $error;

    /**
     * @param array{
     *   productPath?: ?string,
     *   listPrice?: ?float,
     *   listPriceDisplay?: ?string,
     *   tax?: ?TaxDetail,
     *   productTotal?: ?ProductTotal,
     *   error?: ?TaxResultItemError,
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
        $this->error = $values['error'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
