<?php

namespace DFS\Products\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * A term used to highlight the product's special status or importance, such as its ranking or recognition (e.g., "Best Value", "Editor's Choice").
 */
class CreateoneormorenewproductsRequestProductsItemBadge extends JsonSerializableType
{
    /**
     * @var ?string $en A label or designation for the product in English to spotlight its special status.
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
