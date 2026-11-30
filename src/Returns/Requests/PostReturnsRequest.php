<?php

namespace DFS\Returns\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Returns\Types\PostReturnsRequestReturnsItem;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class PostReturnsRequest extends JsonSerializableType
{
    /**
     * @var array<PostReturnsRequestReturnsItem> $returns
     */
    #[JsonProperty('returns'), ArrayType([PostReturnsRequestReturnsItem::class])]
    public array $returns;

    /**
     * @param array{
     *   returns: array<PostReturnsRequestReturnsItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->returns = $values['returns'];
    }
}
