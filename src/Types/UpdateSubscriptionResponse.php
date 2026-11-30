<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Comprehensive schema for the response returned by the "Update a Subscription" endpoint.
 */
class UpdateSubscriptionResponse extends JsonSerializableType
{
    /**
     * @var ?array<UpdateSubscriptionResponseSubscriptionsItem> $subscriptions List of subscription updates.
     */
    #[JsonProperty('subscriptions'), ArrayType([UpdateSubscriptionResponseSubscriptionsItem::class])]
    public ?array $subscriptions;

    /**
     * @param array{
     *   subscriptions?: ?array<UpdateSubscriptionResponseSubscriptionsItem>,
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
