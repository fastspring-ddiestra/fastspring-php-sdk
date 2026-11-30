<?php

namespace DFS\Products\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class CreateoneormorenewproductsRequestProductsItemFulfillment extends JsonSerializableType
{
    /**
     * @var ?CreateoneormorenewproductsRequestProductsItemFulfillmentInstructions $instructions Post-order instructions for the fulfillment, in different languages.
     */
    #[JsonProperty('instructions')]
    public ?CreateoneormorenewproductsRequestProductsItemFulfillmentInstructions $instructions;

    /**
     * @param array{
     *   instructions?: ?CreateoneormorenewproductsRequestProductsItemFulfillmentInstructions,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->instructions = $values['instructions'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
