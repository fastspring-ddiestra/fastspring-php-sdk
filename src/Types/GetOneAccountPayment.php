<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetOneAccountPayment extends JsonSerializableType
{
    /**
     * @var ?int $methods Total of payment methods available.
     */
    #[JsonProperty('methods')]
    public ?int $methods;

    /**
     * @var ?int $active Total of active payment methods available.
     */
    #[JsonProperty('active')]
    public ?int $active;

    /**
     * @param array{
     *   methods?: ?int,
     *   active?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->methods = $values['methods'] ?? null;
        $this->active = $values['active'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
