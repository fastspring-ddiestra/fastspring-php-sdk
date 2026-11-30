<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class SubscriptionHistoryErrorResponseSubscriptionsItem extends JsonSerializableType
{
    /**
     * @var ?string $action Action being performed.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $subscription The unique identifier of the subscription.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $result Result of the action.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?SubscriptionHistoryErrorResponseSubscriptionsItemError $error Details about the error encountered.
     */
    #[JsonProperty('error')]
    public ?SubscriptionHistoryErrorResponseSubscriptionsItemError $error;

    /**
     * @param array{
     *   action?: ?string,
     *   subscription?: ?string,
     *   result?: ?string,
     *   error?: ?SubscriptionHistoryErrorResponseSubscriptionsItemError,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->subscription = $values['subscription'] ?? null;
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
