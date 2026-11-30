<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Withholdings applied to the item.
 */
class PostReturnsResponseReturnsItemItemsItemWithholdings extends JsonSerializableType
{
    /**
     * @var ?bool $taxWithholdings Indicates if tax is withheld for the item.
     */
    #[JsonProperty('taxWithholdings')]
    public ?bool $taxWithholdings;

    /**
     * @param array{
     *   taxWithholdings?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->taxWithholdings = $values['taxWithholdings'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
