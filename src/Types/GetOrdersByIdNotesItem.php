<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetOrdersByIdNotesItem extends JsonSerializableType
{
    /**
     * @var ?string $note The note text.
     */
    #[JsonProperty('note')]
    public ?string $note;

    /**
     * @var ?string $creator Email of the user who added the note.
     */
    #[JsonProperty('creator')]
    public ?string $creator;

    /**
     * @param array{
     *   note?: ?string,
     *   creator?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->note = $values['note'] ?? null;
        $this->creator = $values['creator'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
