<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GroupingCriteriaPaymentMethodsItem extends JsonSerializableType
{
    /**
     * @var ?string $type Payment method type.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $ending Display string for the payment method.
     */
    #[JsonProperty('ending')]
    public ?string $ending;

    /**
     * @param array{
     *   type?: ?string,
     *   ending?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->ending = $values['ending'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
