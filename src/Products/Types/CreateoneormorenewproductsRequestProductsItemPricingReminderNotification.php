<?php

namespace DFS\Products\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Reminder notification settings.
 */
class CreateoneormorenewproductsRequestProductsItemPricingReminderNotification extends JsonSerializableType
{
    /**
     * @var ?bool $enabled Whether reminder notifications are enabled.
     */
    #[JsonProperty('enabled')]
    public ?bool $enabled;

    /**
     * @var ?value-of<CreateoneormorenewproductsRequestProductsItemPricingReminderNotificationInterval> $interval Interval for reminder notifications.
     */
    #[JsonProperty('interval')]
    public ?string $interval;

    /**
     * @var ?int $intervalLength Length of the reminder interval (e.g., 1 week).
     */
    #[JsonProperty('intervalLength')]
    public ?int $intervalLength;

    /**
     * @param array{
     *   enabled?: ?bool,
     *   interval?: ?value-of<CreateoneormorenewproductsRequestProductsItemPricingReminderNotificationInterval>,
     *   intervalLength?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->enabled = $values['enabled'] ?? null;
        $this->interval = $values['interval'] ?? null;
        $this->intervalLength = $values['intervalLength'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
