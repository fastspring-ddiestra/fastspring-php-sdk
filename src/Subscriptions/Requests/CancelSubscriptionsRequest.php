<?php

namespace DFS\Subscriptions\Requests;

use DFS\Core\Json\JsonSerializableType;

class CancelSubscriptionsRequest extends JsonSerializableType
{
    /**
     * Defines when the subscription cancellation should occur:
     *
     * - **Default (End of billing period)**: `1` - Cancels the subscription at the end of the current billing period.
     * - **Immediate Cancellation**: `0` - Cancels the subscription immediately.
     *
     * @var ?int $billingPeriod
     */
    public ?int $billingPeriod;

    /**
     * @param array{
     *   billingPeriod?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->billingPeriod = $values['billingPeriod'] ?? null;
    }
}
