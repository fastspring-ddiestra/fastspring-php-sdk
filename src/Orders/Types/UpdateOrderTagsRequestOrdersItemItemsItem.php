<?php

namespace DFS\Orders\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class UpdateOrderTagsRequestOrdersItemItemsItem extends JsonSerializableType
{
    /**
     * @var ?string $product The product path of the product whose attributes will be added or updated.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?UpdateOrderTagsRequestOrdersItemItemsItemAttributes $attributes
     */
    #[JsonProperty('attributes')]
    public ?UpdateOrderTagsRequestOrdersItemItemsItemAttributes $attributes;

    /**
     * @param array{
     *   product?: ?string,
     *   attributes?: ?UpdateOrderTagsRequestOrdersItemItemsItemAttributes,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->product = $values['product'] ?? null;
        $this->attributes = $values['attributes'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
