<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class ChargeSubscriptionErrorResponseSubscriptionsItem extends JsonSerializableType
{
    /**
     * @var ?string $subscription Unique identifier of the subscription that failed to charge.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $action The action performed on the subscription.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the subscription charge attempt.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?ChargeSubscriptionErrorResponseSubscriptionsItemError $error
     */
    #[JsonProperty('error')]
    public ?ChargeSubscriptionErrorResponseSubscriptionsItemError $error;

    /**
     * @param array{
     *   subscription?: ?string,
     *   action?: ?string,
     *   result?: ?string,
     *   error?: ?ChargeSubscriptionErrorResponseSubscriptionsItemError,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscription = $values['subscription'] ?? null;
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->error = $values['error'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
