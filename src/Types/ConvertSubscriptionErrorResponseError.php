<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Details about the error encountered.
 */
class ConvertSubscriptionErrorResponseError extends JsonSerializableType
{
    /**
     * @var ?string $subscriptionConvert Why the subscription couldn't be converted.
     */
    #[JsonProperty('subscription.convert')]
    public ?string $subscriptionConvert;

    /**
     * @param array{
     *   subscriptionConvert?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscriptionConvert = $values['subscriptionConvert'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
