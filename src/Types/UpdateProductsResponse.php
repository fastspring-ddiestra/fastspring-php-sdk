<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class UpdateProductsResponse extends JsonSerializableType
{
    /**
     * @var ?array<UpdateProductsResponseProductsItem> $products List of products with their update status.
     */
    #[JsonProperty('products'), ArrayType([UpdateProductsResponseProductsItem::class])]
    public ?array $products;

    /**
     * @param array{
     *   products?: ?array<UpdateProductsResponseProductsItem>,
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
