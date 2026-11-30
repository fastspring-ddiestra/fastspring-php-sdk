<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class EstimateSubscriptionErrorResponse404Error extends JsonSerializableType
{
    /**
     * @var ?string $subscription Detailed error message.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @param array{
     *   subscription?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscription = $values['subscription'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
