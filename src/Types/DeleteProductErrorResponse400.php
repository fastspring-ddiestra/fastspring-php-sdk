<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class DeleteProductErrorResponse400 extends JsonSerializableType
{
    /**
     * @var ?array<DeleteProductErrorResponse400ProductsItem> $products
     */
    #[JsonProperty('products'), ArrayType([DeleteProductErrorResponse400ProductsItem::class])]
    public ?array $products;

    /**
     * @param array{
     *   products?: ?array<DeleteProductErrorResponse400ProductsItem>,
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
