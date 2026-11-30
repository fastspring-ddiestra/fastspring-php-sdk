<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class DeleteProductSuccessResponse extends JsonSerializableType
{
    /**
     * @var ?array<DeleteProductSuccessResponseProductsItem> $products
     */
    #[JsonProperty('products'), ArrayType([DeleteProductSuccessResponseProductsItem::class])]
    public ?array $products;

    /**
     * @param array{
     *   products?: ?array<DeleteProductSuccessResponseProductsItem>,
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
