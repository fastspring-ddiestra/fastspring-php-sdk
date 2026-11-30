<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetAllOffersforProductByOfferTypeSuccessResponseProductsItemOffersItemDisplay extends JsonSerializableType
{
    /**
     * @var ?string $en The offer description in English.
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
