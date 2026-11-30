<?php

namespace DFS\Products\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * A call to action related to the product, prompting the customer to take an action (e.g., purchase, learn more).
 */
class CreateoneormorenewproductsRequestProductsItemDescriptionAction extends JsonSerializableType
{
    /**
     * @var ?string $en The action text in English.
     */
    #[JsonProperty('en')]
    public ?string $en;

    /**
     * @param array{
     *   en?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->en = $values['en'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
