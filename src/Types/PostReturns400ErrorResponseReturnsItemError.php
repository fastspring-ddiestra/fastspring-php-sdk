<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Map of error codes (or field names) to human-readable messages.
 */
class PostReturns400ErrorResponseReturnsItemError extends JsonSerializableType
{
    /**
     * @var ?string $product Error message related to the order return request.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @param array{
     *   product?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->product = $values['product'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
