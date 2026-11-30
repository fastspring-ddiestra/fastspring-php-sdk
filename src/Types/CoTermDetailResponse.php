<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Flattened response structure used when retrieving group details via GET.
 */
class CoTermDetailResponse extends JsonSerializableType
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
     * @var ?string $displayName Display name of the group.
     */
    #[JsonProperty('displayName')]
    public ?string $displayName;

    /**
     * @var ?string $account Account ID associated with the group.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?string $initialOrder The ID of the order that initiated the group.
     */
    #[JsonProperty('initialOrder')]
    public ?string $initialOrder;

    /**
     * @var ?int $nextPeriodDate Timestamp of the next billing period start.
     */
    #[JsonProperty('nextPeriodDate')]
    public ?int $nextPeriodDate;

    /**
     * @var ?string $nextPeriodDateDisplay Human-readable display of the next billing date.
     */
    #[JsonProperty('nextPeriodDateDisplay')]
    public ?string $nextPeriodDateDisplay;

    /**
     * @var ?string $nextPeriodDateDisplayIso8601 ISO8601 formatted string of the next billing date.
     */
    #[JsonProperty('nextPeriodDateDisplayISO8601')]
    public ?string $nextPeriodDateDisplayIso8601;

    /**
     * @var ?GroupingCriteria $groupingCriteria
     */
    #[JsonProperty('groupingCriteria')]
    public ?GroupingCriteria $groupingCriteria;

    /**
     * @var ?array<SubscriptionDetail> $subscriptions List of subscriptions currently in the group.
     */
    #[JsonProperty('subscriptions'), ArrayType([SubscriptionDetail::class])]
    public ?array $subscriptions;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   coTermGroupId?: ?string,
     *   displayName?: ?string,
     *   account?: ?string,
     *   initialOrder?: ?string,
     *   nextPeriodDate?: ?int,
     *   nextPeriodDateDisplay?: ?string,
     *   nextPeriodDateDisplayIso8601?: ?string,
     *   groupingCriteria?: ?GroupingCriteria,
     *   subscriptions?: ?array<SubscriptionDetail>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->coTermGroupId = $values['coTermGroupId'] ?? null;
        $this->displayName = $values['displayName'] ?? null;
        $this->account = $values['account'] ?? null;
        $this->initialOrder = $values['initialOrder'] ?? null;
        $this->nextPeriodDate = $values['nextPeriodDate'] ?? null;
        $this->nextPeriodDateDisplay = $values['nextPeriodDateDisplay'] ?? null;
        $this->nextPeriodDateDisplayIso8601 = $values['nextPeriodDateDisplayIso8601'] ?? null;
        $this->groupingCriteria = $values['groupingCriteria'] ?? null;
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
