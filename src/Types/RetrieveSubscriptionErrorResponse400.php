<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Schema for an error response when a subscription-related action fails.
 */
class RetrieveSubscriptionErrorResponse400 extends JsonSerializableType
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
     * @var ?string $result The outcome of the API request. Will be 'error' for an error response.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?RetrieveSubscriptionErrorResponse400Error $error Details of the error.
     */
    #[JsonProperty('error')]
    public ?RetrieveSubscriptionErrorResponse400Error $error;

    /**
     * @var ?array<RetrieveSubscriptionErrorResponse400SubscriptionsItem> $subscriptions An array of related subscription responses, including individual results and errors.
     */
    #[JsonProperty('subscriptions'), ArrayType([RetrieveSubscriptionErrorResponse400SubscriptionsItem::class])]
    public ?array $subscriptions;

    /**
     * @param array{
     *   action?: ?string,
     *   subscription?: ?string,
     *   result?: ?string,
     *   error?: ?RetrieveSubscriptionErrorResponse400Error,
     *   subscriptions?: ?array<RetrieveSubscriptionErrorResponse400SubscriptionsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->subscription = $values['subscription'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->error = $values['error'] ?? null;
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
