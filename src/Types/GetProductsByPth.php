<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class GetProductsByPth extends JsonSerializableType
{
    /**
     * @var ?array<GetProductsByPthProductsItem> $products
     */
    #[JsonProperty('products'), ArrayType([GetProductsByPthProductsItem::class])]
    public ?array $products;

    /**
     * @param array{
     *   products?: ?array<GetProductsByPthProductsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->products = $values['products'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
