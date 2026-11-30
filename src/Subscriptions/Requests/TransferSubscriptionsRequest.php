<?php

namespace DFS\Subscriptions\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Subscriptions\Types\TransferSubscriptionsRequestTargetAccount;
use DFS\Core\Types\ArrayType;

class TransferSubscriptionsRequest extends JsonSerializableType
{
    /**
     * @var string $initiatedBy Email address of the user initiating the transfer.
     */
    #[JsonProperty('initiatedBy')]
    public string $initiatedBy;

    /**
     * @var string $sourceAccountId Identifier of the account that currently owns the subscriptions to transfer.
     */
    #[JsonProperty('sourceAccountId')]
    public string $sourceAccountId;

    /**
     * @var TransferSubscriptionsRequestTargetAccount $targetAccount
     */
    #[JsonProperty('targetAccount')]
    public TransferSubscriptionsRequestTargetAccount $targetAccount;

    /**
     * @var array<string> $subscriptions List of subscription IDs to be transferred.
     */
    #[JsonProperty('subscriptions'), ArrayType(['string'])]
    public array $subscriptions;

    /**
     * @param array{
     *   initiatedBy: string,
     *   sourceAccountId: string,
     *   targetAccount: TransferSubscriptionsRequestTargetAccount,
     *   subscriptions: array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->initiatedBy = $values['initiatedBy'];
        $this->sourceAccountId = $values['sourceAccountId'];
        $this->targetAccount = $values['targetAccount'];
        $this->subscriptions = $values['subscriptions'];
    }
}
