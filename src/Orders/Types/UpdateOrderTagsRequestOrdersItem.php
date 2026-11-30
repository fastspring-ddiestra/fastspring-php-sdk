<?php

namespace DFS\Orders\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class UpdateOrderTagsRequestOrdersItem extends JsonSerializableType
{
    /**
     * @var string $order The order ID to be updated.
     */
    #[JsonProperty('order')]
    public string $order;

    /**
     * @var ?UpdateOrderTagsRequestOrdersItemTags $tags
     */
    #[JsonProperty('tags')]
    public ?UpdateOrderTagsRequestOrdersItemTags $tags;

    /**
     * @var ?array<UpdateOrderTagsRequestOrdersItemItemsItem> $items
     */
    #[JsonProperty('items'), ArrayType([UpdateOrderTagsRequestOrdersItemItemsItem::class])]
    public ?array $items;

    /**
     * @param array{
     *   order: string,
     *   tags?: ?UpdateOrderTagsRequestOrdersItemTags,
     *   items?: ?array<UpdateOrderTagsRequestOrdersItemItemsItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->order = $values['order'];
        $this->tags = $values['tags'] ?? null;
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
