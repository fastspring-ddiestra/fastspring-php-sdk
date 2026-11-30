<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class EventsUpdateError400NotFound extends JsonSerializableType
{
    /**
     * @var ?array<EventsUpdateError400NotFoundEventsItem> $events
     */
    #[JsonProperty('events'), ArrayType([EventsUpdateError400NotFoundEventsItem::class])]
    public ?array $events;

    /**
     * @param array{
     *   events?: ?array<EventsUpdateError400NotFoundEventsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->events = $values['events'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
