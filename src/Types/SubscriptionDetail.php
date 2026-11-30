<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Detailed information about a subscription in a group.
 */
class SubscriptionDetail extends JsonSerializableType
{
    /**
     * @var ?string $subscription The subscription ID.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $baseSubscriptionProduct The product path associated with the subscription.
     */
    #[JsonProperty('baseSubscriptionProduct')]
    public ?string $baseSubscriptionProduct;

    /**
     * @var ?string $baseSubscriptionProductDisplay The display name of the product.
     */
    #[JsonProperty('baseSubscriptionProductDisplay')]
    public ?string $baseSubscriptionProductDisplay;

    /**
     * @var ?int $periodStartDate Timestamp of the current period start.
     */
    #[JsonProperty('periodStartDate')]
    public ?int $periodStartDate;

    /**
     * @var ?string $periodStartDateDisplay Human-readable display of the start date.
     */
    #[JsonProperty('periodStartDateDisplay')]
    public ?string $periodStartDateDisplay;

    /**
     * @var ?string $periodStartDateDisplayIso8601 ISO8601 formatted start date.
     */
    #[JsonProperty('periodStartDateDisplayISO8601')]
    public ?string $periodStartDateDisplayIso8601;

    /**
     * @var ?int $nextPeriodDate Timestamp of the next billing date.
     */
    #[JsonProperty('nextPeriodDate')]
    public ?int $nextPeriodDate;

    /**
     * @var ?string $nextPeriodDateDisplay Human-readable display of the next billing date.
     */
    #[JsonProperty('nextPeriodDateDisplay')]
    public ?string $nextPeriodDateDisplay;

    /**
     * @var ?string $nextPeriodDateDisplayIso8601 ISO8601 formatted next billing date.
     */
    #[JsonProperty('nextPeriodDateDisplayISO8601')]
    public ?string $nextPeriodDateDisplayIso8601;

    /**
     * @var ?string $coTermStatus Current status of the subscription relative to co-terming.
     */
    #[JsonProperty('coTermStatus')]
    public ?string $coTermStatus;

    /**
     * @var ?string $renewalAmount The formatted renewal amount.
     */
    #[JsonProperty('renewalAmount')]
    public ?string $renewalAmount;

    /**
     * @param array{
     *   subscription?: ?string,
     *   baseSubscriptionProduct?: ?string,
     *   baseSubscriptionProductDisplay?: ?string,
     *   periodStartDate?: ?int,
     *   periodStartDateDisplay?: ?string,
     *   periodStartDateDisplayIso8601?: ?string,
     *   nextPeriodDate?: ?int,
     *   nextPeriodDateDisplay?: ?string,
     *   nextPeriodDateDisplayIso8601?: ?string,
     *   coTermStatus?: ?string,
     *   renewalAmount?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscription = $values['subscription'] ?? null;
        $this->baseSubscriptionProduct = $values['baseSubscriptionProduct'] ?? null;
        $this->baseSubscriptionProductDisplay = $values['baseSubscriptionProductDisplay'] ?? null;
        $this->periodStartDate = $values['periodStartDate'] ?? null;
        $this->periodStartDateDisplay = $values['periodStartDateDisplay'] ?? null;
        $this->periodStartDateDisplayIso8601 = $values['periodStartDateDisplayIso8601'] ?? null;
        $this->nextPeriodDate = $values['nextPeriodDate'] ?? null;
        $this->nextPeriodDateDisplay = $values['nextPeriodDateDisplay'] ?? null;
        $this->nextPeriodDateDisplayIso8601 = $values['nextPeriodDateDisplayIso8601'] ?? null;
        $this->coTermStatus = $values['coTermStatus'] ?? null;
        $this->renewalAmount = $values['renewalAmount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
