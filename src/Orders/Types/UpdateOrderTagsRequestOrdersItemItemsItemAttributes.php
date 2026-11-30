<?php

namespace DFS\Orders\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class UpdateOrderTagsRequestOrdersItemItemsItemAttributes extends JsonSerializableType
{
    /**
     * @var ?string $attributeKey1 The attribute to be added or updated.
     */
    #[JsonProperty('AttributeKey1')]
    public ?string $attributeKey1;

    /**
     * @var ?string $attributeKey2 The attribute to be added or updated.
     */
    #[JsonProperty('AttributeKey2')]
    public ?string $attributeKey2;

    /**
     * @param array{
     *   attributeKey1?: ?string,
     *   attributeKey2?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->attributeKey1 = $values['attributeKey1'] ?? null;
        $this->attributeKey2 = $values['attributeKey2'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
