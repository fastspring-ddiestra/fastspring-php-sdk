<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class TransferSubscriptionSuccessResponseFailedSubscriptionsItem extends JsonSerializableType
{
    /**
     * @var ?string $subscriptionId The ID of the subscription that could not be transferred.
     */
    #[JsonProperty('subscriptionId')]
    public ?string $subscriptionId;

    /**
     * @var ?string $errorMessage Human-readable explanation of why the transfer failed.
     */
    #[JsonProperty('errorMessage')]
    public ?string $errorMessage;

    /**
     * @var ?string $errorCode Machine-readable code categorizing the failure reason.
     */
    #[JsonProperty('errorCode')]
    public ?string $errorCode;

    /**
     * @param array{
     *   subscriptionId?: ?string,
     *   errorMessage?: ?string,
     *   errorCode?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscriptionId = $values['subscriptionId'] ?? null;
        $this->errorMessage = $values['errorMessage'] ?? null;
        $this->errorCode = $values['errorCode'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
