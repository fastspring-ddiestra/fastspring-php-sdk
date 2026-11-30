<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GroupingCriteriaIntervalItem extends JsonSerializableType
{
    /**
     * @var ?string $unit The interval unit.
     */
    #[JsonProperty('unit')]
    public ?string $unit;

    /**
     * @var ?int $length The interval length.
     */
    #[JsonProperty('length')]
    public ?int $length;

    /**
     * @param array{
     *   unit?: ?string,
     *   length?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->unit = $values['unit'] ?? null;
        $this->length = $values['length'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
