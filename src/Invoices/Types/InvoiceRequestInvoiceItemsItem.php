<?php

namespace DFS\Invoices\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class InvoiceRequestInvoiceItemsItem extends JsonSerializableType
{
    /**
     * @var string $productPath Product identifier or catalog path.
     */
    #[JsonProperty('productPath')]
    public string $productPath;

    /**
     * @var int $quantity Number of units purchased.
     */
    #[JsonProperty('quantity')]
    public int $quantity;

    /**
     * @var ?string $sku Stock Keeping Unit (SKU) identifier.
     */
    #[JsonProperty('sku')]
    public ?string $sku;

    /**
     * @var bool $useCatalogPricing Whether to use pricing from the catalog.
     */
    #[JsonProperty('useCatalogPricing')]
    public bool $useCatalogPricing;

    /**
     * @var ?string $display Display name override for this item.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @var ?string $summary Short description of the item.
     */
    #[JsonProperty('summary')]
    public ?string $summary;

    /**
     * @var ?string $extendedItemDescription Additional descriptive text displayed below the corresponding line item on the invoice. Useful for including custom details, disclaimers, or item-specific notes that appear directly beneath the product entry.
     */
    #[JsonProperty('extendedItemDescription')]
    public ?string $extendedItemDescription;

    /**
     * @param array{
     *   productPath: string,
     *   quantity: int,
     *   useCatalogPricing: bool,
     *   sku?: ?string,
     *   display?: ?string,
     *   summary?: ?string,
     *   extendedItemDescription?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->productPath = $values['productPath'];
        $this->quantity = $values['quantity'];
        $this->sku = $values['sku'] ?? null;
        $this->useCatalogPricing = $values['useCatalogPricing'];
        $this->display = $values['display'] ?? null;
        $this->summary = $values['summary'] ?? null;
        $this->extendedItemDescription = $values['extendedItemDescription'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
