<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class PostReturns400ErrorResponse extends JsonSerializableType
{
    /**
     * @var ?array<PostReturns400ErrorResponseReturnsItem> $returns
     */
    #[JsonProperty('returns'), ArrayType([PostReturns400ErrorResponseReturnsItem::class])]
    public ?array $returns;

    /**
     * @param array{
     *   returns?: ?array<PostReturns400ErrorResponseReturnsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->returns = $values['returns'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
