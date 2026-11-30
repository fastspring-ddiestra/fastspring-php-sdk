<?php

namespace DFS\Products\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class CreateoneormorenewproductsRequestProductsItemDescription extends JsonSerializableType
{
    /**
     * @var ?CreateoneormorenewproductsRequestProductsItemDescriptionSummary $summary A brief summary of the product.
     */
    #[JsonProperty('summary')]
    public ?CreateoneormorenewproductsRequestProductsItemDescriptionSummary $summary;

    /**
     * @var ?CreateoneormorenewproductsRequestProductsItemDescriptionAction $action A call to action related to the product, prompting the customer to take an action (e.g., purchase, learn more).
     */
    #[JsonProperty('action')]
    public ?CreateoneormorenewproductsRequestProductsItemDescriptionAction $action;

    /**
     * @var ?CreateoneormorenewproductsRequestProductsItemDescriptionFull $full A full detailed description of the product, often used for more in-depth product information.
     */
    #[JsonProperty('full')]
    public ?CreateoneormorenewproductsRequestProductsItemDescriptionFull $full;

    /**
     * @param array{
     *   summary?: ?CreateoneormorenewproductsRequestProductsItemDescriptionSummary,
     *   action?: ?CreateoneormorenewproductsRequestProductsItemDescriptionAction,
     *   full?: ?CreateoneormorenewproductsRequestProductsItemDescriptionFull,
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
