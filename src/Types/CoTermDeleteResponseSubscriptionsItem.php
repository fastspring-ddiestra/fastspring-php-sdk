<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class CoTermDeleteResponseSubscriptionsItem extends JsonSerializableType
{
    /**
     * @var ?string $subscription The ID of the subscription.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $status The new status of the subscription.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @param array{
     *   subscription?: ?string,
     *   status?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscription = $values['subscription'] ?? null;
        $this->status = $values['status'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
