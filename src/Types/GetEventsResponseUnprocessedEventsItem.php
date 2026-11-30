<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetEventsResponseUnprocessedEventsItem extends JsonSerializableType
{
    /**
     * @var ?string $id Identifier for the event in data array.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?bool $processed Indicates if this event has been processed.
     */
    #[JsonProperty('processed')]
    public ?bool $processed;

    /**
     * @var ?int $created Creation timestamp of the event.
     */
    #[JsonProperty('created')]
    public ?int $created;

    /**
     * @var ?value-of<EventType> $type
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?bool $live Indicates if the event occurred in a live environment.
     */
    #[JsonProperty('live')]
    public ?bool $live;

    /**
     * @var ?GetEventsResponseUnprocessedEventsItemData $data Detailed data associated with the event.
     */
    #[JsonProperty('data')]
    public ?GetEventsResponseUnprocessedEventsItemData $data;

    /**
     * @var ?string $event Unique identifier for the specific event.
     */
    #[JsonProperty('event')]
    public ?string $event;

    /**
     * @param array{
     *   id?: ?string,
     *   processed?: ?bool,
     *   created?: ?int,
     *   type?: ?value-of<EventType>,
     *   live?: ?bool,
     *   data?: ?GetEventsResponseUnprocessedEventsItemData,
     *   event?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->processed = $values['processed'] ?? null;
        $this->created = $values['created'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->live = $values['live'] ?? null;
        $this->data = $values['data'] ?? null;
        $this->event = $values['event'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
