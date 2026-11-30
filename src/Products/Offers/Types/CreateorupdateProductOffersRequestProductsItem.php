<?php

namespace DFS\Products\Offers\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class CreateorupdateProductOffersRequestProductsItem extends JsonSerializableType
{
    /**
     * @var ?string $product The unique identifier for the product.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?array<CreateorupdateProductOffersRequestProductsItemOffersItem> $offers
     */
    #[JsonProperty('offers'), ArrayType([CreateorupdateProductOffersRequestProductsItemOffersItem::class])]
    public ?array $offers;

    /**
     * @param array{
     *   product?: ?string,
     *   offers?: ?array<CreateorupdateProductOffersRequestProductsItemOffersItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->product = $values['product'] ?? null;
        $this->offers = $values['offers'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
