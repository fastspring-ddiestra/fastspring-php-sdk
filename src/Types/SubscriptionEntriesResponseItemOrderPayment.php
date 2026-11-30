<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Payment details for the order.
 */
class SubscriptionEntriesResponseItemOrderPayment extends JsonSerializableType
{
    /**
     * @var ?string $type Payment type used in the order.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $cardEnding Last four digits of the payment card used.
     */
    #[JsonProperty('cardEnding')]
    public ?string $cardEnding;

    /**
     * @param array{
     *   type?: ?string,
     *   cardEnding?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->cardEnding = $values['cardEnding'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
