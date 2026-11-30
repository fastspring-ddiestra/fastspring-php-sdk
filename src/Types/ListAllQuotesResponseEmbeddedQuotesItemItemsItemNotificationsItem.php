<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class ListAllQuotesResponseEmbeddedQuotesItemItemsItemNotificationsItem extends JsonSerializableType
{
    /**
     * @var ?string $notificationType Type of notification (e.g., PAYMENT_REMINDER).
     */
    #[JsonProperty('notificationType')]
    public ?string $notificationType;

    /**
     * @var ?bool $enabled Indicates if the notification is enabled.
     */
    #[JsonProperty('enabled')]
    public ?bool $enabled;

    /**
     * @var ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItemNotificationsItemIntervalsItem> $intervals Interval definitions for sending notifications.
     */
    #[JsonProperty('intervals'), ArrayType([ListAllQuotesResponseEmbeddedQuotesItemItemsItemNotificationsItemIntervalsItem::class])]
    public ?array $intervals;

    /**
     * @var ?string $firstIntervalUnit Unit for the first notification interval.
     */
    #[JsonProperty('firstIntervalUnit')]
    public ?string $firstIntervalUnit;

    /**
     * @var ?int $firstIntervalLength Length of the first interval.
     */
    #[JsonProperty('firstIntervalLength')]
    public ?int $firstIntervalLength;

    /**
     * @var ?int $firstIntervalCount How many times the first interval repeats.
     */
    #[JsonProperty('firstIntervalCount')]
    public ?int $firstIntervalCount;

    /**
     * @param array{
     *   notificationType?: ?string,
     *   enabled?: ?bool,
     *   intervals?: ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItemNotificationsItemIntervalsItem>,
     *   firstIntervalUnit?: ?string,
     *   firstIntervalLength?: ?int,
     *   firstIntervalCount?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->notificationType = $values['notificationType'] ?? null;
        $this->enabled = $values['enabled'] ?? null;
        $this->intervals = $values['intervals'] ?? null;
        $this->firstIntervalUnit = $values['firstIntervalUnit'] ?? null;
        $this->firstIntervalLength = $values['firstIntervalLength'] ?? null;
        $this->firstIntervalCount = $values['firstIntervalCount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
