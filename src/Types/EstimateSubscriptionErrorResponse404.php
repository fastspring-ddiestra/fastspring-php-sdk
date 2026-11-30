<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class EstimateSubscriptionErrorResponse404 extends JsonSerializableType
{
    /**
     * @var ?string $status The action performed by the API call.
     */
    #[JsonProperty('status')]
    public ?string $status;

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
     * @var ?EstimateSubscriptionErrorResponse404Error $error
     */
    #[JsonProperty('error')]
    public ?EstimateSubscriptionErrorResponse404Error $error;

    /**
     * @param array{
     *   status?: ?string,
     *   subscription?: ?string,
     *   result?: ?string,
     *   error?: ?EstimateSubscriptionErrorResponse404Error,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->status = $values['status'] ?? null;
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
