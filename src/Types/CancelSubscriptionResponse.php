<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Response schema for successfully canceling a subscription.
 */
class CancelSubscriptionResponse extends JsonSerializableType
{
    /**
     * @var ?array<CancelSubscriptionResponseSubscriptionsItem> $subscriptions A list of subscription cancellation details.
     */
    #[JsonProperty('subscriptions'), ArrayType([CancelSubscriptionResponseSubscriptionsItem::class])]
    public ?array $subscriptions;

    /**
     * @param array{
     *   subscriptions?: ?array<CancelSubscriptionResponseSubscriptionsItem>,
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
