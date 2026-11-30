<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Response containing pricing and proration estimates.
 */
class CoTermEstimateResponse extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the operation.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?string $coTermGroupId Unique identifier for the co-term group.
     */
    #[JsonProperty('coTermGroupId')]
    public ?string $coTermGroupId;

    /**
     * @var ?string $account Account ID associated with the group.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?string $currency The currency code for the estimate.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?string $utc The timezone used for the estimate dates.
     */
    #[JsonProperty('UTC')]
    public ?string $utc;

    /**
     * @var ?int $periodStartDate Timestamp of the estimated period start.
     */
    #[JsonProperty('periodStartDate')]
    public ?int $periodStartDate;

    /**
     * @var ?string $periodStartDateDisplay Human-readable display of the period start date.
     */
    #[JsonProperty('periodStartDateDisplay')]
    public ?string $periodStartDateDisplay;

    /**
     * @var ?string $periodStartDateDisplayIso8601 ISO8601 formatted string of the period start date.
     */
    #[JsonProperty('periodStartDateDisplayISO8601')]
    public ?string $periodStartDateDisplayIso8601;

    /**
     * @var ?int $periodEndDate Timestamp of the estimated period end.
     */
    #[JsonProperty('periodEndDate')]
    public ?int $periodEndDate;

    /**
     * @var ?string $periodEndDateDisplay Human-readable display of the period end date.
     */
    #[JsonProperty('periodEndDateDisplay')]
    public ?string $periodEndDateDisplay;

    /**
     * @var ?string $periodEndDateDisplayIso8601 ISO8601 formatted string of the period end date.
     */
    #[JsonProperty('periodEndDateDisplayISO8601')]
    public ?string $periodEndDateDisplayIso8601;

    /**
     * @var ?array<SubscriptionEstimate> $subscriptions Detailed breakdown of the estimate per subscription.
     */
    #[JsonProperty('subscriptions'), ArrayType([SubscriptionEstimate::class])]
    public ?array $subscriptions;

    /**
     * @var ?AmountDue $amountDueTotal
     */
    #[JsonProperty('amountDueTotal')]
    public ?AmountDue $amountDueTotal;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   coTermGroupId?: ?string,
     *   account?: ?string,
     *   currency?: ?string,
     *   utc?: ?string,
     *   periodStartDate?: ?int,
     *   periodStartDateDisplay?: ?string,
     *   periodStartDateDisplayIso8601?: ?string,
     *   periodEndDate?: ?int,
     *   periodEndDateDisplay?: ?string,
     *   periodEndDateDisplayIso8601?: ?string,
     *   subscriptions?: ?array<SubscriptionEstimate>,
     *   amountDueTotal?: ?AmountDue,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->coTermGroupId = $values['coTermGroupId'] ?? null;
        $this->account = $values['account'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->utc = $values['utc'] ?? null;
        $this->periodStartDate = $values['periodStartDate'] ?? null;
        $this->periodStartDateDisplay = $values['periodStartDateDisplay'] ?? null;
        $this->periodStartDateDisplayIso8601 = $values['periodStartDateDisplayIso8601'] ?? null;
        $this->periodEndDate = $values['periodEndDate'] ?? null;
        $this->periodEndDateDisplay = $values['periodEndDateDisplay'] ?? null;
        $this->periodEndDateDisplayIso8601 = $values['periodEndDateDisplayIso8601'] ?? null;
        $this->subscriptions = $values['subscriptions'] ?? null;
        $this->amountDueTotal = $values['amountDueTotal'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
