<?php

namespace DFS\Orders\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class UpdateOrderTagsRequestOrdersItemTags extends JsonSerializableType
{
    /**
     * @var ?string $tagKey1 The order tag to be added or updated.
     */
    #[JsonProperty('TagKey1')]
    public ?string $tagKey1;

    /**
     * @var ?string $tagKey2 The order tag to be added or updated.
     */
    #[JsonProperty('TagKey2')]
    public ?string $tagKey2;

    /**
     * @param array{
     *   tagKey1?: ?string,
     *   tagKey2?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->tagKey1 = $values['tagKey1'] ?? null;
        $this->tagKey2 = $values['tagKey2'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
