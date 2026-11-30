<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class ListAllQuotesResponseEmbeddedQuotesItemItemsItemTaxesItem extends JsonSerializableType
{
    /**
     * @var ?float $taxValue Tax amount for this item.
     */
    #[JsonProperty('taxValue')]
    public ?float $taxValue;

    /**
     * @var ?float $totalTaxable Total taxable amount for this item.
     */
    #[JsonProperty('totalTaxable')]
    public ?float $totalTaxable;

    /**
     * @param array{
     *   taxValue?: ?float,
     *   totalTaxable?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->taxValue = $values['taxValue'] ?? null;
        $this->totalTaxable = $values['totalTaxable'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
