<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class TransferSubscriptionSuccessResponse extends JsonSerializableType
{
    /**
     * @var ?string $status HTTP status code indicating the result of the transfer operation.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $siteId Unique identifier of the site where the subscriptions reside.
     */
    #[JsonProperty('siteId')]
    public ?string $siteId;

    /**
     * @var ?string $sourceAccountId Unique identifier of the account from which subscriptions were transferred.
     */
    #[JsonProperty('sourceAccountId')]
    public ?string $sourceAccountId;

    /**
     * @var ?string $targetAccountId Unique identifier of the account to which subscriptions were transferred.
     */
    #[JsonProperty('targetAccountId')]
    public ?string $targetAccountId;

    /**
     * @var ?array<string> $transferredSubscriptions List of subscription IDs that were successfully transferred.
     */
    #[JsonProperty('transferredSubscriptions'), ArrayType(['string'])]
    public ?array $transferredSubscriptions;

    /**
     * @var ?array<TransferSubscriptionSuccessResponseFailedSubscriptionsItem> $failedSubscriptions Details of any subscriptions that failed to transfer.
     */
    #[JsonProperty('failedSubscriptions'), ArrayType([TransferSubscriptionSuccessResponseFailedSubscriptionsItem::class])]
    public ?array $failedSubscriptions;

    /**
     * @var ?array<string> $remainingSubscriptions List of subscription IDs still associated with the source account after the transfer.
     */
    #[JsonProperty('remainingSubscriptions'), ArrayType(['string'])]
    public ?array $remainingSubscriptions;

    /**
     * @param array{
     *   status?: ?string,
     *   siteId?: ?string,
     *   sourceAccountId?: ?string,
     *   targetAccountId?: ?string,
     *   transferredSubscriptions?: ?array<string>,
     *   failedSubscriptions?: ?array<TransferSubscriptionSuccessResponseFailedSubscriptionsItem>,
     *   remainingSubscriptions?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->status = $values['status'] ?? null;
        $this->siteId = $values['siteId'] ?? null;
        $this->sourceAccountId = $values['sourceAccountId'] ?? null;
        $this->targetAccountId = $values['targetAccountId'] ?? null;
        $this->transferredSubscriptions = $values['transferredSubscriptions'] ?? null;
        $this->failedSubscriptions = $values['failedSubscriptions'] ?? null;
        $this->remainingSubscriptions = $values['remainingSubscriptions'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
