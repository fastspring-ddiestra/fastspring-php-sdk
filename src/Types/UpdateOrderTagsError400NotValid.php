<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class UpdateOrderTagsError400NotValid extends JsonSerializableType
{
    /**
     * @var ?array<UpdateOrderTagsError400NotValidOrdersItem> $orders
     */
    #[JsonProperty('orders'), ArrayType([UpdateOrderTagsError400NotValidOrdersItem::class])]
    public ?array $orders;

    /**
     * @param array{
     *   orders?: ?array<UpdateOrderTagsError400NotValidOrdersItem>,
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
