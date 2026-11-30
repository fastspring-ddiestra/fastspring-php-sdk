<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class EstimateSubscriptionSuccessResponse extends JsonSerializableType
{
    /**
     * @var ?string $subscription Unique identifier for the subscription.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $currency The subscription currency.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?string $timezone The timezone of the subscription.
     */
    #[JsonProperty('timezone')]
    public ?string $timezone;

    /**
     * @var ?int $periodStartDate Start date of the current billing period in epoch milliseconds.
     */
    #[JsonProperty('periodStartDate')]
    public ?int $periodStartDate;

    /**
     * @var ?string $periodStartDateDisplay Human-readable format of the start date.
     */
    #[JsonProperty('periodStartDateDisplay')]
    public ?string $periodStartDateDisplay;

    /**
     * @var ?string $periodStartDateDisplayIso8601 ISO 8601 format of the start date.
     */
    #[JsonProperty('periodStartDateDisplayISO8601')]
    public ?string $periodStartDateDisplayIso8601;

    /**
     * @var ?int $periodEndDate End date of the current billing period in epoch milliseconds.
     */
    #[JsonProperty('periodEndDate')]
    public ?int $periodEndDate;

    /**
     * @var ?string $periodEndDateDisplay Human-readable format of the end date.
     */
    #[JsonProperty('periodEndDateDisplay')]
    public ?string $periodEndDateDisplay;

    /**
     * @var ?string $periodEndDateDisplayIso8601 ISO 8601 format of the end date.
     */
    #[JsonProperty('periodEndDateDisplayISO8601')]
    public ?string $periodEndDateDisplayIso8601;

    /**
     * @var ?bool $isProratable Indicates whether this subscription change is eligible for proration.
     */
    #[JsonProperty('isProratable')]
    public ?bool $isProratable;

    /**
     * Indicates whether proration is available for this subscription change.
     * When `Available`, the estimated charge or credit shown in this response
     * will apply when you confirm the plan change. All other values indicate
     * that proration cannot proceed and the reason why.
     *
     * Possible values:
     *
     * - `Available` — Proration is available.
     * - `The subscription is inactive.` — The subscription must be active for proration to apply.
     * - `The subscription is scheduled to be paused.` — Proration is not available while a pause is scheduled.
     * - `The subscription is currently paused.` — Proration cannot be applied to a paused subscription.
     * - `The subscription doesn't have a payment method on file.` — A payment method is required for proration.
     * - `The payment method associated with the subscription can't be used for proration.` — The current payment method does not support proration.
     * - `Subscriptions in the trial period are not eligible for proration.` — Trial subscriptions cannot be prorated.
     * - `Subscriptions in the trial period are not eligible for proration. The subscription is scheduled to be paused.` — Combined trial and scheduled-pause condition.
     * - `Managed subscriptions are not eligible for proration.` — Managed subscriptions use a separate billing flow.
     * - `The subscription is either currently on, or has passed the re-bill and can't be prorated.` — The subscription is at or past its re-bill date.
     * - `The subscription can't be prorated since there are no successful payments posted to it.` — At least one successful payment is required.
     * - `The subscription can't be prorated as the payment is no longer refundable.` — The refund window for the current period has closed.
     *
     * @var ?string $prorationStatus
     */
    #[JsonProperty('prorationStatus')]
    public ?string $prorationStatus;

    /**
     * @var ?string $endDate Subscription end date, if set. Null for indefinitely-renewing subscriptions.
     */
    #[JsonProperty('endDate')]
    public ?string $endDate;

    /**
     * @var ?string $endDateDisplay Human-readable format of the subscription end date.
     */
    #[JsonProperty('endDateDisplay')]
    public ?string $endDateDisplay;

    /**
     * @var ?string $endDateDisplayIso8601 ISO 8601 format of the subscription end date.
     */
    #[JsonProperty('endDateDisplayISO8601')]
    public ?string $endDateDisplayIso8601;

    /**
     * @var ?int $remainingPeriods Number of remaining billing periods. Returns `-1` for indefinite renewal.
     */
    #[JsonProperty('remainingPeriods')]
    public ?int $remainingPeriods;

    /**
     * @var ?int $nextChargeDate Date of the next scheduled charge in epoch milliseconds.
     */
    #[JsonProperty('nextChargeDate')]
    public ?int $nextChargeDate;

    /**
     * @var ?string $nextChargeDateDisplay Human-readable format of the next charge date.
     */
    #[JsonProperty('nextChargeDateDisplay')]
    public ?string $nextChargeDateDisplay;

    /**
     * @var ?string $nextChargeDateDisplayIso8601 ISO 8601 format of the next charge date.
     */
    #[JsonProperty('nextChargeDateDisplayISO8601')]
    public ?string $nextChargeDateDisplayIso8601;

    /**
     * @var ?EstimateSubscriptionSuccessResponseDiscountTotals $discountTotals Discount amounts broken down by type.
     */
    #[JsonProperty('discountTotals')]
    public ?EstimateSubscriptionSuccessResponseDiscountTotals $discountTotals;

    /**
     * @var ?EstimateSubscriptionSuccessResponseCurrentPlan $currentPlan Details of the current subscription plan.
     */
    #[JsonProperty('currentPlan')]
    public ?EstimateSubscriptionSuccessResponseCurrentPlan $currentPlan;

    /**
     * @var ?EstimateSubscriptionSuccessResponseProposedPlan $proposedPlan Details of the proposed subscription plan.
     */
    #[JsonProperty('proposedPlan')]
    public ?EstimateSubscriptionSuccessResponseProposedPlan $proposedPlan;

    /**
     * @var ?EstimateSubscriptionSuccessResponseAmountDue $amountDue Details of the amount due for the proration.
     */
    #[JsonProperty('amountDue')]
    public ?EstimateSubscriptionSuccessResponseAmountDue $amountDue;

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
     *   isProratable?: ?bool,
     *   prorationStatus?: ?string,
     *   endDate?: ?string,
     *   endDateDisplay?: ?string,
     *   endDateDisplayIso8601?: ?string,
     *   remainingPeriods?: ?int,
     *   nextChargeDate?: ?int,
     *   nextChargeDateDisplay?: ?string,
     *   nextChargeDateDisplayIso8601?: ?string,
     *   discountTotals?: ?EstimateSubscriptionSuccessResponseDiscountTotals,
     *   currentPlan?: ?EstimateSubscriptionSuccessResponseCurrentPlan,
     *   proposedPlan?: ?EstimateSubscriptionSuccessResponseProposedPlan,
     *   amountDue?: ?EstimateSubscriptionSuccessResponseAmountDue,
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
        $this->isProratable = $values['isProratable'] ?? null;
        $this->prorationStatus = $values['prorationStatus'] ?? null;
        $this->endDate = $values['endDate'] ?? null;
        $this->endDateDisplay = $values['endDateDisplay'] ?? null;
        $this->endDateDisplayIso8601 = $values['endDateDisplayIso8601'] ?? null;
        $this->remainingPeriods = $values['remainingPeriods'] ?? null;
        $this->nextChargeDate = $values['nextChargeDate'] ?? null;
        $this->nextChargeDateDisplay = $values['nextChargeDateDisplay'] ?? null;
        $this->nextChargeDateDisplayIso8601 = $values['nextChargeDateDisplayIso8601'] ?? null;
        $this->discountTotals = $values['discountTotals'] ?? null;
        $this->currentPlan = $values['currentPlan'] ?? null;
        $this->proposedPlan = $values['proposedPlan'] ?? null;
        $this->amountDue = $values['amountDue'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
