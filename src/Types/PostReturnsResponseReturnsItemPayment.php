<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Payment details associated with the return.
 */
class PostReturnsResponseReturnsItemPayment extends JsonSerializableType
{
    /**
     * @var ?string $type Type of payment.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $cardEnding Last four digits of the card used for the payment.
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
