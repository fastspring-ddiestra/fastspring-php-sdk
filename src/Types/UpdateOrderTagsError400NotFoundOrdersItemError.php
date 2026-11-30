<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class UpdateOrderTagsError400NotFoundOrdersItemError extends JsonSerializableType
{
    /**
     * @var ?string $order A message describing the error.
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
