<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Response returned after deleting a co-term group.
 */
class CoTermDeleteResponse extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the operation.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?array<CoTermDeleteResponseSubscriptionsItem> $subscriptions List of subscriptions that were ungrouped.
     */
    #[JsonProperty('subscriptions'), ArrayType([CoTermDeleteResponseSubscriptionsItem::class])]
    public ?array $subscriptions;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   subscriptions?: ?array<CoTermDeleteResponseSubscriptionsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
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
