<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Response schema for the charge request as a whole. Note this schema covers both per-subscription successes and per-subscription payment failures (e.g., insufficient funds, soft decline) — those failures no longer trigger a `400` and instead appear here with `result: error`. Only requests that FastSpring rejects outright (hard decline blocking retry, or max retries exceeded) return a `400` with `ChargeSubscriptionErrorResponse` instead.
 */
class ChargeSubscriptionResponse extends JsonSerializableType
{
    /**
     * @var ?array<ChargeSubscriptionResponseSubscriptionsItem> $subscriptions
     */
    #[JsonProperty('subscriptions'), ArrayType([ChargeSubscriptionResponseSubscriptionsItem::class])]
    public ?array $subscriptions;

    /**
     * @param array{
     *   subscriptions?: ?array<ChargeSubscriptionResponseSubscriptionsItem>,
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
