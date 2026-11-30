<?php

namespace DFS\Subscriptions\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class ChargeSubscriptionRequestSubscriptionsItem extends JsonSerializableType
{
    /**
     * @var string $subscription Unique identifier of the subscription to charge. We recommended a max of 50 subscription IDs in a request body batch.
     */
    #[JsonProperty('subscription')]
    public string $subscription;

    /**
     * @var ?value-of<ChargeSubscriptionRequestSubscriptionsItemSimulate> $simulate Optional. Simulates the charge outcome instead of performing a real transaction, for testing purposes.
     */
    #[JsonProperty('simulate')]
    public ?string $simulate;

    /**
     * @var ?string $reasonCode Only used when `simulate` is `failure`. The FastSpringReasonCode to trigger on this simulated renewal, allowing callers to test handling of a specific decline reason.
     */
    #[JsonProperty('reasonCode')]
    public ?string $reasonCode;

    /**
     * @param array{
     *   subscription: string,
     *   simulate?: ?value-of<ChargeSubscriptionRequestSubscriptionsItemSimulate>,
     *   reasonCode?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->subscription = $values['subscription'];
        $this->simulate = $values['simulate'] ?? null;
        $this->reasonCode = $values['reasonCode'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
