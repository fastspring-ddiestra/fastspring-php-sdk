<?php

namespace DFS\Products\Offers\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class CreateorupdateProductOffersRequestProductsItemOffersItem extends JsonSerializableType
{
    /**
     * @var ?value-of<CreateorupdateProductOffersRequestProductsItemOffersItemType> $type The type of offer.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?CreateorupdateProductOffersRequestProductsItemOffersItemDisplay $display
     */
    #[JsonProperty('display')]
    public ?CreateorupdateProductOffersRequestProductsItemOffersItemDisplay $display;

    /**
     * @var ?array<string> $items
     */
    #[JsonProperty('items'), ArrayType(['string'])]
    public ?array $items;

    /**
     * @param array{
     *   type?: ?value-of<CreateorupdateProductOffersRequestProductsItemOffersItemType>,
     *   display?: ?CreateorupdateProductOffersRequestProductsItemOffersItemDisplay,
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
