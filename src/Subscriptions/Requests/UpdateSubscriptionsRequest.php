<?php

namespace DFS\Subscriptions\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Subscriptions\Types\UpdateSubscriptionsRequestSubscriptionsItem;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class UpdateSubscriptionsRequest extends JsonSerializableType
{
    /**
     * @var array<UpdateSubscriptionsRequestSubscriptionsItem> $subscriptions List of subscription changes to apply.
     */
    #[JsonProperty('subscriptions'), ArrayType([UpdateSubscriptionsRequestSubscriptionsItem::class])]
    public array $subscriptions;

    /**
     * @param array{
     *   subscriptions: array<UpdateSubscriptionsRequestSubscriptionsItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->subscriptions = $values['subscriptions'];
    }
}
