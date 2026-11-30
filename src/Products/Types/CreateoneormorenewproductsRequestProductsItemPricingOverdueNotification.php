<?php

namespace DFS\Products\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Overdue notification settings.
 */
class CreateoneormorenewproductsRequestProductsItemPricingOverdueNotification extends JsonSerializableType
{
    /**
     * @var ?bool $enabled Whether overdue notifications are enabled.
     */
    #[JsonProperty('enabled')]
    public ?bool $enabled;

    /**
     * @var ?value-of<CreateoneormorenewproductsRequestProductsItemPricingOverdueNotificationInterval> $interval Interval for overdue notifications.
     */
    #[JsonProperty('interval')]
    public ?string $interval;

    /**
     * @var ?int $intervalLength Length of the overdue notification interval (e.g., 1 week).
     */
    #[JsonProperty('intervalLength')]
    public ?int $intervalLength;

    /**
     * @var ?int $amount Total number of times an overdue notification will be sent over the interval length.
     */
    #[JsonProperty('amount')]
    public ?int $amount;

    /**
     * @param array{
     *   enabled?: ?bool,
     *   interval?: ?value-of<CreateoneormorenewproductsRequestProductsItemPricingOverdueNotificationInterval>,
     *   intervalLength?: ?int,
     *   amount?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->enabled = $values['enabled'] ?? null;
        $this->interval = $values['interval'] ?? null;
        $this->intervalLength = $values['intervalLength'] ?? null;
        $this->amount = $values['amount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
