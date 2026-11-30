<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Withholding details for the item.
 */
class SubscriptionEntriesResponseItemOrderItemsItemWithholdings extends JsonSerializableType
{
    /**
     * @var ?bool $taxWithholdings Indicates if tax withholdings apply.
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
