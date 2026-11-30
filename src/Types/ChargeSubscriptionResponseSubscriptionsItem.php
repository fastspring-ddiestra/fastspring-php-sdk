<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class ChargeSubscriptionResponseSubscriptionsItem extends JsonSerializableType
{
    /**
     * @var ?string $subscription Identifier of the charged subscription.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $action Action performed (e.g., subscription.charge).
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?value-of<ChargeSubscriptionResponseSubscriptionsItemResult> $result Result of the charge attempt for this subscription.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?ChargeSubscriptionResponseSubscriptionsItemError $error Present only when `result` is `error`.
     */
    #[JsonProperty('error')]
    public ?ChargeSubscriptionResponseSubscriptionsItemError $error;

    /**
     * @param array{
     *   subscription?: ?string,
     *   action?: ?string,
     *   result?: ?value-of<ChargeSubscriptionResponseSubscriptionsItemResult>,
     *   error?: ?ChargeSubscriptionResponseSubscriptionsItemError,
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
