<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class UpdateOrderTagsResponse extends JsonSerializableType
{
    /**
     * @var ?array<UpdateOrderTagsResponseOrdersItem> $orders
     */
    #[JsonProperty('orders'), ArrayType([UpdateOrderTagsResponseOrdersItem::class])]
    public ?array $orders;

    /**
     * @param array{
     *   orders?: ?array<UpdateOrderTagsResponseOrdersItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->orders = $values['orders'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
