<?php

namespace DFS\Products\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Products\Types\CreateoneormorenewproductsRequestProductsItem;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class CreateoneormorenewproductsRequest extends JsonSerializableType
{
    /**
     * @var array<CreateoneormorenewproductsRequestProductsItem> $products
     */
    #[JsonProperty('products'), ArrayType([CreateoneormorenewproductsRequestProductsItem::class])]
    public array $products;

    /**
     * @param array{
     *   products: array<CreateoneormorenewproductsRequestProductsItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->products = $values['products'];
    }
}
