<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class CancelSubscriptionResponseSubscriptionsItem extends JsonSerializableType
{
    /**
     * @var ?string $subscription The unique identifier of the subscription that was canceled.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $action The action performed on the subscription.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the cancellation request (e.g., success or error).
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @param array{
     *   subscription?: ?string,
     *   action?: ?string,
     *   result?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscription = $values['subscription'] ?? null;
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
