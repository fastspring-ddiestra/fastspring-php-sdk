<?php

namespace DFS\Products\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Post-order instructions for the fulfillment, in different languages.
 */
class CreateoneormorenewproductsRequestProductsItemFulfillmentInstructions extends JsonSerializableType
{
    /**
     * @var ?string $en Fulfillment instructions in English, such as shipping or handling information.
     */
    #[JsonProperty('en')]
    public ?string $en;

    /**
     * @var ?string $es Fulfillment instructions in Spanish.
     */
    #[JsonProperty('es')]
    public ?string $es;

    /**
     * @param array{
     *   en?: ?string,
     *   es?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->en = $values['en'] ?? null;
        $this->es = $values['es'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
