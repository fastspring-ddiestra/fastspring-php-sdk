<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetProductsOffersErrorResponse400ProductsItemError extends JsonSerializableType
{
    /**
     * @var ?string $product The error message indicating the specific problem.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @param array{
     *   product?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->product = $values['product'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
