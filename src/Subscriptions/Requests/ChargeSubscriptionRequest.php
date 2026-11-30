<?php

namespace DFS\Subscriptions\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Subscriptions\Types\ChargeSubscriptionRequestSubscriptionsItem;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class ChargeSubscriptionRequest extends JsonSerializableType
{
    /**
     * @var array<ChargeSubscriptionRequestSubscriptionsItem> $subscriptions List of subscriptions to charge.
     */
    #[JsonProperty('subscriptions'), ArrayType([ChargeSubscriptionRequestSubscriptionsItem::class])]
    public array $subscriptions;

    /**
     * @param array{
     *   subscriptions: array<ChargeSubscriptionRequestSubscriptionsItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->subscriptions = $values['subscriptions'];
    }
}
