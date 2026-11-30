<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Estimation details for a single subscription.
 */
class SubscriptionEstimate extends JsonSerializableType
{
    /**
     * @var ?string $subscription The subscription ID.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $currency Currency code.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?string $timezone Timezone code.
     */
    #[JsonProperty('timezone')]
    public ?string $timezone;

    /**
     * @var ?int $periodStartDate Timestamp of the period start.
     */
    #[JsonProperty('periodStartDate')]
    public ?int $periodStartDate;

    /**
     * @var ?string $periodStartDateDisplay Display string for period start.
     */
    #[JsonProperty('periodStartDateDisplay')]
    public ?string $periodStartDateDisplay;

    /**
     * @var ?string $periodStartDateDisplayIso8601 ISO8601 string for period start.
     */
    #[JsonProperty('periodStartDateDisplayISO8601')]
    public ?string $periodStartDateDisplayIso8601;

    /**
     * @var ?int $periodEndDate Timestamp of the period end.
     */
    #[JsonProperty('periodEndDate')]
    public ?int $periodEndDate;

    /**
     * @var ?string $periodEndDateDisplay Display string for period end.
     */
    #[JsonProperty('periodEndDateDisplay')]
    public ?string $periodEndDateDisplay;

    /**
     * @var ?string $periodEndDateDisplayIso8601 ISO8601 string for period end.
     */
    #[JsonProperty('periodEndDateDisplayISO8601')]
    public ?string $periodEndDateDisplayIso8601;

    /**
     * @var ?int $remainingPeriods Number of periods remaining.
     */
    #[JsonProperty('remainingPeriods')]
    public ?int $remainingPeriods;

    /**
     * @var ?int $nextChargeDate Timestamp of the next charge.
     */
    #[JsonProperty('nextChargeDate')]
    public ?int $nextChargeDate;

    /**
     * @var ?string $nextChargeDateDisplay Display string for next charge.
     */
    #[JsonProperty('nextChargeDateDisplay')]
    public ?string $nextChargeDateDisplay;

    /**
     * @var ?string $nextChargeDateDisplayIso8601 ISO8601 string for next charge.
     */
    #[JsonProperty('nextChargeDateDisplayISO8601')]
    public ?string $nextChargeDateDisplayIso8601;

    /**
     * @var ?bool $isProratable Whether the subscription supports proration.
     */
    #[JsonProperty('isProratable')]
    public ?bool $isProratable;

    /**
     * @var ?string $prorationStatus Status of the proration calculation.
     */
    #[JsonProperty('prorationStatus')]
    public ?string $prorationStatus;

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
     * @var ?string $status Overall status of the estimate for this subscription.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @param array{
     *   subscription?: ?string,
     *   currency?: ?string,
     *   timezone?: ?string,
     *   periodStartDate?: ?int,
     *   periodStartDateDisplay?: ?string,
     *   periodStartDateDisplayIso8601?: ?string,
     *   periodEndDate?: ?int,
     *   periodEndDateDisplay?: ?string,
     *   periodEndDateDisplayIso8601?: ?string,
     *   remainingPeriods?: ?int,
     *   nextChargeDate?: ?int,
     *   nextChargeDateDisplay?: ?string,
     *   nextChargeDateDisplayIso8601?: ?string,
     *   isProratable?: ?bool,
     *   prorationStatus?: ?string,
     *   currentPlan?: ?PlanSnapshot,
     *   proposedPlan?: ?PlanSnapshot,
     *   amountDue?: ?AmountDue,
     *   discountTotals?: ?DiscountTotals,
     *   status?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscription = $values['subscription'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->timezone = $values['timezone'] ?? null;
        $this->periodStartDate = $values['periodStartDate'] ?? null;
        $this->periodStartDateDisplay = $values['periodStartDateDisplay'] ?? null;
        $this->periodStartDateDisplayIso8601 = $values['periodStartDateDisplayIso8601'] ?? null;
        $this->periodEndDate = $values['periodEndDate'] ?? null;
        $this->periodEndDateDisplay = $values['periodEndDateDisplay'] ?? null;
        $this->periodEndDateDisplayIso8601 = $values['periodEndDateDisplayIso8601'] ?? null;
        $this->remainingPeriods = $values['remainingPeriods'] ?? null;
        $this->nextChargeDate = $values['nextChargeDate'] ?? null;
        $this->nextChargeDateDisplay = $values['nextChargeDateDisplay'] ?? null;
        $this->nextChargeDateDisplayIso8601 = $values['nextChargeDateDisplayIso8601'] ?? null;
        $this->isProratable = $values['isProratable'] ?? null;
        $this->prorationStatus = $values['prorationStatus'] ?? null;
        $this->currentPlan = $values['currentPlan'] ?? null;
        $this->proposedPlan = $values['proposedPlan'] ?? null;
        $this->amountDue = $values['amountDue'] ?? null;
        $this->discountTotals = $values['discountTotals'] ?? null;
        $this->status = $values['status'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
