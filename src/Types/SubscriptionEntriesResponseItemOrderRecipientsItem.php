<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class SubscriptionEntriesResponseItemOrderRecipientsItem extends JsonSerializableType
{
    /**
     * @var ?SubscriptionEntriesResponseRecipient $recipient Recipient details.
     */
    #[JsonProperty('recipient')]
    public ?SubscriptionEntriesResponseRecipient $recipient;

    /**
     * @param array{
     *   recipient?: ?SubscriptionEntriesResponseRecipient,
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
