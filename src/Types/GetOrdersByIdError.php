<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class GetOrdersByIdError extends JsonSerializableType
{
    /**
     * @var ?array<GetOrdersByIdErrorOrdersItem> $orders List of order responses from the API.
     */
    #[JsonProperty('orders'), ArrayType([GetOrdersByIdErrorOrdersItem::class])]
    public ?array $orders;

    /**
     * @param array{
     *   orders?: ?array<GetOrdersByIdErrorOrdersItem>,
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
