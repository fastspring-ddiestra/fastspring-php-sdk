<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class CreateProductsResponse extends JsonSerializableType
{
    /**
     * @var ?array<CreateProductsResponseProductsItem> $products
     */
    #[JsonProperty('products'), ArrayType([CreateProductsResponseProductsItem::class])]
    public ?array $products;

    /**
     * @param array{
     *   products?: ?array<CreateProductsResponseProductsItem>,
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
