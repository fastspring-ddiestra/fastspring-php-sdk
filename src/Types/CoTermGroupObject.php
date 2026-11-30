<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Nested object representing the group data in a Create response.
 */
class CoTermGroupObject extends JsonSerializableType
{
    /**
     * @var ?string $coTermGroupId Unique identifier for the co-term group.
     */
    #[JsonProperty('coTermGroupId')]
    public ?string $coTermGroupId;

    /**
     * @var ?string $displayName Display name of the group.
     */
    #[JsonProperty('displayName')]
    public ?string $displayName;

    /**
     * @var ?array<GroupingCriteria> $groupingCriteria List of criteria used to validate the group.
     */
    #[JsonProperty('groupingCriteria'), ArrayType([GroupingCriteria::class])]
    public ?array $groupingCriteria;

    /**
     * @var ?array<CoTermGroupObjectSubscriptionsItem> $subscriptions List of subscriptions in the group.
     */
    #[JsonProperty('subscriptions'), ArrayType([CoTermGroupObjectSubscriptionsItem::class])]
    public ?array $subscriptions;

    /**
     * @param array{
     *   coTermGroupId?: ?string,
     *   displayName?: ?string,
     *   groupingCriteria?: ?array<GroupingCriteria>,
     *   subscriptions?: ?array<CoTermGroupObjectSubscriptionsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->coTermGroupId = $values['coTermGroupId'] ?? null;
        $this->displayName = $values['displayName'] ?? null;
        $this->groupingCriteria = $values['groupingCriteria'] ?? null;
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
