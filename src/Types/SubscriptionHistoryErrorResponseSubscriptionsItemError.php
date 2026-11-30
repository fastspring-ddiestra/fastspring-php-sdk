<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Details about the error encountered.
 */
class SubscriptionHistoryErrorResponseSubscriptionsItemError extends JsonSerializableType
{
    /**
     * @var ?string $subscription The error message related to the subscription.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @param array{
     *   subscription?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscription = $values['subscription'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
