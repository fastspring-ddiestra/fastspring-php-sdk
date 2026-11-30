<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class GetAllOffersforProductByOfferTypeSuccessResponseProductsItemOffersItem extends JsonSerializableType
{
    /**
     * @var ?value-of<GetAllOffersforProductByOfferTypeSuccessResponseProductsItemOffersItemType> $type The type of offer.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?GetAllOffersforProductByOfferTypeSuccessResponseProductsItemOffersItemDisplay $display
     */
    #[JsonProperty('display')]
    public ?GetAllOffersforProductByOfferTypeSuccessResponseProductsItemOffersItemDisplay $display;

    /**
     * @var ?array<string> $items
     */
    #[JsonProperty('items'), ArrayType(['string'])]
    public ?array $items;

    /**
     * @param array{
     *   type?: ?value-of<GetAllOffersforProductByOfferTypeSuccessResponseProductsItemOffersItemType>,
     *   display?: ?GetAllOffersforProductByOfferTypeSuccessResponseProductsItemOffersItemDisplay,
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
