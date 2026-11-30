<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class GetAllOffersforProductByOfferTypeSuccessResponse extends JsonSerializableType
{
    /**
     * @var ?array<GetAllOffersforProductByOfferTypeSuccessResponseProductsItem> $products
     */
    #[JsonProperty('products'), ArrayType([GetAllOffersforProductByOfferTypeSuccessResponseProductsItem::class])]
    public ?array $products;

    /**
     * @param array{
     *   products?: ?array<GetAllOffersforProductByOfferTypeSuccessResponseProductsItem>,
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
