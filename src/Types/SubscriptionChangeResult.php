<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Polymorphic result. Contains 'status' for execution, or full plan details for preview.
 */
class SubscriptionChangeResult extends JsonSerializableType
{
    /**
     * @var ?string $subscription The subscription ID.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $status Returned during execution or failure.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?SubscriptionChangeResultError $error Error details if the operation failed for this subscription.
     */
    #[JsonProperty('error')]
    public ?SubscriptionChangeResultError $error;

    /**
     * @var ?PlanSnapshot $currentPlan
     */
    #[JsonProperty('currentPlan')]
    public ?PlanSnapshot $currentPlan;

    /**
     * @var ?PlanSnapshot $proposedPlan
     */
    #[JsonProperty('proposedPlan')]
    public ?PlanSnapshot $proposedPlan;

    /**
     * @var ?AmountDue $amountDue
     */
    #[JsonProperty('amountDue')]
    public ?AmountDue $amountDue;

    /**
     * @var ?DiscountTotals $discountTotals
     */
    #[JsonProperty('discountTotals')]
    public ?DiscountTotals $discountTotals;

    /**
     * @param array{
     *   subscription?: ?string,
     *   status?: ?string,
     *   error?: ?SubscriptionChangeResultError,
     *   currentPlan?: ?PlanSnapshot,
     *   proposedPlan?: ?PlanSnapshot,
     *   amountDue?: ?AmountDue,
     *   discountTotals?: ?DiscountTotals,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscription = $values['subscription'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->error = $values['error'] ?? null;
        $this->currentPlan = $values['currentPlan'] ?? null;
        $this->proposedPlan = $values['proposedPlan'] ?? null;
        $this->amountDue = $values['amountDue'] ?? null;
        $this->discountTotals = $values['discountTotals'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
