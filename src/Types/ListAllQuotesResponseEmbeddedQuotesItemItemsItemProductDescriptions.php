<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Localized display and summary of the product.
 */
class ListAllQuotesResponseEmbeddedQuotesItemItemsItemProductDescriptions extends JsonSerializableType
{
    /**
     * @var ?ListAllQuotesResponseEmbeddedQuotesItemItemsItemProductDescriptionsDisplay $display Localized display text.
     */
    #[JsonProperty('display')]
    public ?ListAllQuotesResponseEmbeddedQuotesItemItemsItemProductDescriptionsDisplay $display;

    /**
     * @var ?ListAllQuotesResponseEmbeddedQuotesItemItemsItemProductDescriptionsSummary $summary Localized summary text.
     */
    #[JsonProperty('summary')]
    public ?ListAllQuotesResponseEmbeddedQuotesItemItemsItemProductDescriptionsSummary $summary;

    /**
     * @param array{
     *   display?: ?ListAllQuotesResponseEmbeddedQuotesItemItemsItemProductDescriptionsDisplay,
     *   summary?: ?ListAllQuotesResponseEmbeddedQuotesItemItemsItemProductDescriptionsSummary,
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
