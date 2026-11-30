<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class CoTermGroupObjectSubscriptionsItem extends JsonSerializableType
{
    /**
     * @var ?string $subscription The subscription ID.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $status The status of the subscription within the group.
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
