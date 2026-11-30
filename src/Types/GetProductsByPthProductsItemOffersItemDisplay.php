<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetProductsByPthProductsItemOffersItemDisplay extends JsonSerializableType
{
    /**
     * @var ?string $en The message or description for the offer in English.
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
