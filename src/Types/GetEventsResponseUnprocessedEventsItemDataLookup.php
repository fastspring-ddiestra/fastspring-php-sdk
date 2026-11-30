<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetEventsResponseUnprocessedEventsItemDataLookup extends JsonSerializableType
{
    /**
     * @var ?string $global Lookup identifiers for the event.
     */
    #[JsonProperty('global')]
    public ?string $global;

    /**
     * @param array{
     *   global?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->global = $values['global'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
