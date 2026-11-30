<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class GetProductsByPthProductsItemOffersItem extends JsonSerializableType
{
    /**
     * @var ?value-of<GetProductsByPthProductsItemOffersItemType> $type A specific type of offer available for the product.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?GetProductsByPthProductsItemOffersItemDisplay $display
     */
    #[JsonProperty('display')]
    public ?GetProductsByPthProductsItemOffersItemDisplay $display;

    /**
     * @var ?array<string> $items List of product items included in the offer.
     */
    #[JsonProperty('items'), ArrayType(['string'])]
    public ?array $items;

    /**
     * @param array{
     *   type?: ?value-of<GetProductsByPthProductsItemOffersItemType>,
     *   display?: ?GetProductsByPthProductsItemOffersItemDisplay,
     *   items?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->display = $values['display'] ?? null;
        $this->items = $values['items'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
