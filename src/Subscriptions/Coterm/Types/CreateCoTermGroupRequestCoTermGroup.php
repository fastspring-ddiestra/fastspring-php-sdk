<?php

namespace DFS\Subscriptions\Coterm\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Container for the group details.
 */
class CreateCoTermGroupRequestCoTermGroup extends JsonSerializableType
{
    /**
     * @var ?string $displayName A human-readable name for the group.
     */
    #[JsonProperty('displayName')]
    public ?string $displayName;

    /**
     * @var ?array<string> $subscriptions List of Subscription IDs to include in the group.
     */
    #[JsonProperty('subscriptions'), ArrayType(['string'])]
    public ?array $subscriptions;

    /**
     * @param array{
     *   displayName?: ?string,
     *   subscriptions?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->displayName = $values['displayName'] ?? null;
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
