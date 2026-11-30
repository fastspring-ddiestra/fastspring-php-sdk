<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Error response schema returned when a subscription is rejected outright and cannot be charged. This is now limited to two cases: a hard decline on the last rebill attempt with no payment method update since, or a subscription that has exceeded its max retry limit. Routine payment failures (insufficient funds, soft decline, etc.) no longer return this response — see `ChargeSubscriptionResponse` (200) instead.
 */
class ChargeSubscriptionErrorResponse extends JsonSerializableType
{
    /**
     * @var ?array<ChargeSubscriptionErrorResponseSubscriptionsItem> $subscriptions
     */
    #[JsonProperty('subscriptions'), ArrayType([ChargeSubscriptionErrorResponseSubscriptionsItem::class])]
    public ?array $subscriptions;

    /**
     * @param array{
     *   subscriptions?: ?array<ChargeSubscriptionErrorResponseSubscriptionsItem>,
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
