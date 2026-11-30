<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Error response when a subscription history cannot be retrieved.
 */
class SubscriptionHistoryErrorResponse extends JsonSerializableType
{
    /**
     * @var ?array<SubscriptionHistoryErrorResponseSubscriptionsItem> $subscriptions Array containing details of the subscription and error.
     */
    #[JsonProperty('subscriptions'), ArrayType([SubscriptionHistoryErrorResponseSubscriptionsItem::class])]
    public ?array $subscriptions;

    /**
     * @param array{
     *   subscriptions?: ?array<SubscriptionHistoryErrorResponseSubscriptionsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscriptions = $values['subscriptions'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
