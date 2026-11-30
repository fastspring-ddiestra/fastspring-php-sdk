<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class EstimateSubscriptionErrorResponse400 extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed by the API call.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $subscription The subscription ID relevant to the request.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $result The outcome of the API request.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?EstimateSubscriptionErrorResponse400Error $error
     */
    #[JsonProperty('error')]
    public ?EstimateSubscriptionErrorResponse400Error $error;

    /**
     * @param array{
     *   action?: ?string,
     *   subscription?: ?string,
     *   result?: ?string,
     *   error?: ?EstimateSubscriptionErrorResponse400Error,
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
