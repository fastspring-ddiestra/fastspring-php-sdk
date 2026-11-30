<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Description details for the product.
 */
class GetProductsByPthProductsItemDescription extends JsonSerializableType
{
    /**
     * @var ?GetProductsByPthProductsItemDescriptionSummary $summary A brief summary of the product.
     */
    #[JsonProperty('summary')]
    public ?GetProductsByPthProductsItemDescriptionSummary $summary;

    /**
     * @var ?GetProductsByPthProductsItemDescriptionAction $action A call to action related to the product, prompting the customer to take an action (e.g., purchase, learn more).
     */
    #[JsonProperty('action')]
    public ?GetProductsByPthProductsItemDescriptionAction $action;

    /**
     * @var ?GetProductsByPthProductsItemDescriptionFull $full A full detailed description of the product, often used for more in-depth product information.
     */
    #[JsonProperty('full')]
    public ?GetProductsByPthProductsItemDescriptionFull $full;

    /**
     * @param array{
     *   summary?: ?GetProductsByPthProductsItemDescriptionSummary,
     *   action?: ?GetProductsByPthProductsItemDescriptionAction,
     *   full?: ?GetProductsByPthProductsItemDescriptionFull,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->summary = $values['summary'] ?? null;
        $this->action = $values['action'] ?? null;
        $this->full = $values['full'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
