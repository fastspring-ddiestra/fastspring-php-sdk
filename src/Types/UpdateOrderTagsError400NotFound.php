<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class UpdateOrderTagsError400NotFound extends JsonSerializableType
{
    /**
     * @var ?array<UpdateOrderTagsError400NotFoundOrdersItem> $orders
     */
    #[JsonProperty('orders'), ArrayType([UpdateOrderTagsError400NotFoundOrdersItem::class])]
    public ?array $orders;

    /**
     * @param array{
     *   orders?: ?array<UpdateOrderTagsError400NotFoundOrdersItem>,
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
