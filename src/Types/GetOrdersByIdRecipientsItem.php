<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetOrdersByIdRecipientsItem extends JsonSerializableType
{
    /**
     * @var ?GetOrdersByIdRecipient $recipient
     */
    #[JsonProperty('recipient')]
    public ?GetOrdersByIdRecipient $recipient;

    /**
     * @param array{
     *   recipient?: ?GetOrdersByIdRecipient,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->recipient = $values['recipient'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
