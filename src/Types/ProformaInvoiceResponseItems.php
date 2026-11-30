<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Details of the items in the proforma invoice.
 */
class ProformaInvoiceResponseItems extends JsonSerializableType
{
    /**
     * @var ?string $subscription Unique identifier for the subscription.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $currency Currency of the items.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?string $timezone Timezone of the items.
     */
    #[JsonProperty('timezone')]
    public ?string $timezone;

    /**
     * @var ?int $periodStartDate Start date of the period in epoch milliseconds.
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
     * @var ?int $periodEndDate End date of the period in epoch milliseconds.
     */
    #[JsonProperty('periodEndDate')]
    public ?int $periodEndDate;

    /**
     * @var ?string $periodEndDateDisplay Human-readable format of the end date.
     */
    #[JsonProperty('periodEndDateDisplay')]
    public ?string $periodEndDateDisplay;

    /**
     * @var ?string $periodEndDateDisplayIso8601 End date of the period in ISO 8601 format.
     */
    #[JsonProperty('periodEndDateDisplayISO8601')]
    public ?string $periodEndDateDisplayIso8601;

    /**
     * @var ?string $endDate End date of the subscription.
     */
    #[JsonProperty('endDate')]
    public ?string $endDate;

    /**
     * @var ?string $endDateDisplay End date of the subscription in human-readable format.
     */
    #[JsonProperty('endDateDisplay')]
    public ?string $endDateDisplay;

    /**
     * @var ?string $endDateDisplayIso8601 End date of the subscription in ISO 8601 format.
     */
    #[JsonProperty('endDateDisplayISO8601')]
    public ?string $endDateDisplayIso8601;

    /**
     * @var ?int $remainingPeriods Number of remaining periods.
     */
    #[JsonProperty('remainingPeriods')]
    public ?int $remainingPeriods;

    /**
     * @var ?int $nextChargeDate Next charge date in epoch milliseconds.
     */
    #[JsonProperty('nextChargeDate')]
    public ?int $nextChargeDate;

    /**
     * @var ?string $nextChargeDateDisplay Next charge date in human-readable format.
     */
    #[JsonProperty('nextChargeDateDisplay')]
    public ?string $nextChargeDateDisplay;

    /**
     * @var ?string $nextChargeDateDisplayIso8601 Next charge date in ISO 8601 format.
     */
    #[JsonProperty('nextChargeDateDisplayISO8601')]
    public ?string $nextChargeDateDisplayIso8601;

    /**
     * @var ?bool $isProratable Indicates if the subscription is proratable.
     */
    #[JsonProperty('isProratable')]
    public ?bool $isProratable;

    /**
     * @var ?string $prorationStatus Proration status of the subscription.
     */
    #[JsonProperty('prorationStatus')]
    public ?string $prorationStatus;

    /**
     * @var ?ProformaInvoiceResponseItemsCurrentPlan $currentPlan Current plan details.
     */
    #[JsonProperty('currentPlan')]
    public ?ProformaInvoiceResponseItemsCurrentPlan $currentPlan;

    /**
     * @var ?ProformaInvoiceResponseItemsProposedPlan $proposedPlan Proposed plan details.
     */
    #[JsonProperty('proposedPlan')]
    public ?ProformaInvoiceResponseItemsProposedPlan $proposedPlan;

    /**
     * @var ?ProformaInvoiceResponseItemsAmountDue $amountDue Details of the amount due.
     */
    #[JsonProperty('amountDue')]
    public ?ProformaInvoiceResponseItemsAmountDue $amountDue;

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
     *   endDate?: ?string,
     *   endDateDisplay?: ?string,
     *   endDateDisplayIso8601?: ?string,
     *   remainingPeriods?: ?int,
     *   nextChargeDate?: ?int,
     *   nextChargeDateDisplay?: ?string,
     *   nextChargeDateDisplayIso8601?: ?string,
     *   isProratable?: ?bool,
     *   prorationStatus?: ?string,
     *   currentPlan?: ?ProformaInvoiceResponseItemsCurrentPlan,
     *   proposedPlan?: ?ProformaInvoiceResponseItemsProposedPlan,
     *   amountDue?: ?ProformaInvoiceResponseItemsAmountDue,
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
        $this->endDate = $values['endDate'] ?? null;
        $this->endDateDisplay = $values['endDateDisplay'] ?? null;
        $this->endDateDisplayIso8601 = $values['endDateDisplayIso8601'] ?? null;
        $this->remainingPeriods = $values['remainingPeriods'] ?? null;
        $this->nextChargeDate = $values['nextChargeDate'] ?? null;
        $this->nextChargeDateDisplay = $values['nextChargeDateDisplay'] ?? null;
        $this->nextChargeDateDisplayIso8601 = $values['nextChargeDateDisplayIso8601'] ?? null;
        $this->isProratable = $values['isProratable'] ?? null;
        $this->prorationStatus = $values['prorationStatus'] ?? null;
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
