<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Response schema for subscription changes.
 */
class SubscriptionHistoryResponse extends JsonSerializableType
{
    /**
     * @var ?string $currency The currency in which the transactions are made.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?string $timezone The timezone associated with the changes.
     */
    #[JsonProperty('timezone')]
    public ?string $timezone;

    /**
     * @var ?array<SubscriptionHistoryResponseChangesItem> $changes List of changes associated with the subscription.
     */
    #[JsonProperty('changes'), ArrayType([SubscriptionHistoryResponseChangesItem::class])]
    public ?array $changes;

    /**
     * @param array{
     *   currency?: ?string,
     *   timezone?: ?string,
     *   changes?: ?array<SubscriptionHistoryResponseChangesItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->currency = $values['currency'] ?? null;
        $this->timezone = $values['timezone'] ?? null;
        $this->changes = $values['changes'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
