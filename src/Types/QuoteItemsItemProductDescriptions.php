<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Localized display and summary of the product.
 */
class QuoteItemsItemProductDescriptions extends JsonSerializableType
{
    /**
     * @var ?QuoteItemsItemProductDescriptionsDisplay $display Localized display text.
     */
    #[JsonProperty('display')]
    public ?QuoteItemsItemProductDescriptionsDisplay $display;

    /**
     * @var ?QuoteItemsItemProductDescriptionsSummary $summary Localized summary text.
     */
    #[JsonProperty('summary')]
    public ?QuoteItemsItemProductDescriptionsSummary $summary;

    /**
     * @param array{
     *   display?: ?QuoteItemsItemProductDescriptionsDisplay,
     *   summary?: ?QuoteItemsItemProductDescriptionsSummary,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->display = $values['display'] ?? null;
        $this->summary = $values['summary'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
