<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class PostReturnsResponse extends JsonSerializableType
{
    /**
     * @var ?array<PostReturnsResponseReturnsItem> $returns
     */
    #[JsonProperty('returns'), ArrayType([PostReturnsResponseReturnsItem::class])]
    public ?array $returns;

    /**
     * @param array{
     *   returns?: ?array<PostReturnsResponseReturnsItem>,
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
