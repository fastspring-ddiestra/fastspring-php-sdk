<?php

namespace DFS\Products\Offers\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Products\Offers\Types\CreateorupdateProductOffersRequestProductsItem;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class CreateorupdateProductOffersRequest extends JsonSerializableType
{
    /**
     * @var ?array<CreateorupdateProductOffersRequestProductsItem> $products
     */
    #[JsonProperty('products'), ArrayType([CreateorupdateProductOffersRequestProductsItem::class])]
    public ?array $products;

    /**
     * @param array{
     *   products?: ?array<CreateorupdateProductOffersRequestProductsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->products = $values['products'] ?? null;
    }
}
