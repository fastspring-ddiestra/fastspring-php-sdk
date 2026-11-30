<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class RetrieveSubscriptionErrorResponse400SubscriptionsItem extends JsonSerializableType
{
    /**
     * @var ?string $action The API action performed.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $subscription The unique identifier for the subscription.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $result The outcome of the API request.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?RetrieveSubscriptionErrorResponse400SubscriptionsItemError $error Details of the error.
     */
    #[JsonProperty('error')]
    public ?RetrieveSubscriptionErrorResponse400SubscriptionsItemError $error;

    /**
     * @param array{
     *   action?: ?string,
     *   subscription?: ?string,
     *   result?: ?string,
     *   error?: ?RetrieveSubscriptionErrorResponse400SubscriptionsItemError,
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
