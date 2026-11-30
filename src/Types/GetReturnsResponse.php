<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class GetReturnsResponse extends JsonSerializableType
{
    /**
     * @var ?array<GetReturnsResponseReturnsItem> $returns
     */
    #[JsonProperty('returns'), ArrayType([GetReturnsResponseReturnsItem::class])]
    public ?array $returns;

    /**
     * @param array{
     *   returns?: ?array<GetReturnsResponseReturnsItem>,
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
