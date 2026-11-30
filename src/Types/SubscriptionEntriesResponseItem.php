<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DateTime;
use DFS\Core\Types\Date;

class SubscriptionEntriesResponseItem extends JsonSerializableType
{
    /**
     * @var ?string $id Unique identifier for the subscription order.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?DateTime $beginEntryDate Date when the subscription entry begins.
     */
    #[JsonProperty('beginEntryDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $beginEntryDate;

    /**
     * @var ?DateTime $beginPeriodDate Start date of the subscription period.
     */
    #[JsonProperty('beginPeriodDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $beginPeriodDate;

    /**
     * @var ?DateTime $endPeriodDate End date of the subscription period.
     */
    #[JsonProperty('endPeriodDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $endPeriodDate;

    /**
     * @var ?SubscriptionEntriesResponseItemOrder $order Details about the order associated with the subscription.
     */
    #[JsonProperty('order')]
    public ?SubscriptionEntriesResponseItemOrder $order;

    /**
     * @param array{
     *   id?: ?string,
     *   beginEntryDate?: ?DateTime,
     *   beginPeriodDate?: ?DateTime,
     *   endPeriodDate?: ?DateTime,
     *   order?: ?SubscriptionEntriesResponseItemOrder,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->beginEntryDate = $values['beginEntryDate'] ?? null;
        $this->beginPeriodDate = $values['beginPeriodDate'] ?? null;
        $this->endPeriodDate = $values['endPeriodDate'] ?? null;
        $this->order = $values['order'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
