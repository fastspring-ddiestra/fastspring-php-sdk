<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class ChargeSubscriptionErrorResponseSubscriptionsItemError extends JsonSerializableType
{
    /**
     * @var ?string $subscription Description of the error encountered during the subscription charge attempt. New cases: "Last transaction was hard decline. Retry is blocked until payment method updated." when the buyer has had a hard decline on the last rebill attempt and hasn't updated their payment method, and "Max retries reached." when the buyer has had repeated soft failures over the max retry limit.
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
