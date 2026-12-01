<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * One entry per product in the request. Each product is created or updated independently, so a
 * single response can mix created and updated products: check `action` on each entry.
 */
class CreateOrUpdateProductsResponse extends JsonSerializableType
{
    /**
     * @var ?array<CreateOrUpdateProductsResponseProductsItem> $products
     */
    #[JsonProperty('products'), ArrayType([CreateOrUpdateProductsResponseProductsItem::class])]
    public ?array $products;

    /**
     * @param array{
     *   products?: ?array<CreateOrUpdateProductsResponseProductsItem>,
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
