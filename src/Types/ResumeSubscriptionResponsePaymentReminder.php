<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Details about the payment reminder interval.
 */
class ResumeSubscriptionResponsePaymentReminder extends JsonSerializableType
{
    /**
     * @var ?string $intervalUnit Unit of the payment reminder interval (e.g., week, month).
     */
    #[JsonProperty('intervalUnit')]
    public ?string $intervalUnit;

    /**
     * @var ?int $intervalLength Length of the payment reminder interval.
     */
    #[JsonProperty('intervalLength')]
    public ?int $intervalLength;

    /**
     * @param array{
     *   intervalUnit?: ?string,
     *   intervalLength?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->intervalUnit = $values['intervalUnit'] ?? null;
        $this->intervalLength = $values['intervalLength'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
