<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class EventsUpdateError400NotFoundEventsItem extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed by the API call.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $event The unique order identifier.
     */
    #[JsonProperty('event')]
    public ?string $event;

    /**
     * @var ?string $result The result of the action (e.g., success or error).
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?EventsUpdateError400NotFoundEventsItemError $error
     */
    #[JsonProperty('error')]
    public ?EventsUpdateError400NotFoundEventsItemError $error;

    /**
     * @param array{
     *   action?: ?string,
     *   event?: ?string,
     *   result?: ?string,
     *   error?: ?EventsUpdateError400NotFoundEventsItemError,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->event = $values['event'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->error = $values['error'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
