<?php

namespace DFS\Orders\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Orders\Types\UpdateOrderTagsRequestOrdersItem;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class UpdateOrderTagsRequest extends JsonSerializableType
{
    /**
     * @var array<UpdateOrderTagsRequestOrdersItem> $orders
     */
    #[JsonProperty('orders'), ArrayType([UpdateOrderTagsRequestOrdersItem::class])]
    public array $orders;

    /**
     * @param array{
     *   orders: array<UpdateOrderTagsRequestOrdersItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->orders = $values['orders'];
    }
}
