<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Fulfillment details for the item.
 */
class SubscriptionEntriesResponseItemOrderItemsItemFulfillments extends JsonSerializableType
{
    /**
     * @var ?string $instructions Fulfillment instructions for the item.
     */
    #[JsonProperty('instructions')]
    public ?string $instructions;

    /**
     * @param array{
     *   instructions?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->instructions = $values['instructions'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
