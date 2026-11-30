<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Details of any errors encountered during the API call.
 */
class GetOrdersByIdErrorOrdersItemError extends JsonSerializableType
{
    /**
     * @var ?string $order Error message indicating the specific issue with the order.
     */
    #[JsonProperty('order')]
    public ?string $order;

    /**
     * @param array{
     *   order?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->order = $values['order'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
