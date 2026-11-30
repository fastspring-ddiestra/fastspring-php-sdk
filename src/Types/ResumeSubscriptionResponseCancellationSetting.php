<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Settings related to subscription cancellation.
 */
class ResumeSubscriptionResponseCancellationSetting extends JsonSerializableType
{
    /**
     * @var ?string $cancellation Type of cancellation setting (e.g., AFTER_LAST_NOTIFICATION).
     */
    #[JsonProperty('cancellation')]
    public ?string $cancellation;

    /**
     * @var ?string $intervalUnit Unit of the cancellation interval (e.g., week, month).
     */
    #[JsonProperty('intervalUnit')]
    public ?string $intervalUnit;

    /**
     * @var ?int $intervalLength Length of the cancellation interval.
     */
    #[JsonProperty('intervalLength')]
    public ?int $intervalLength;

    /**
     * @param array{
     *   cancellation?: ?string,
     *   intervalUnit?: ?string,
     *   intervalLength?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->cancellation = $values['cancellation'] ?? null;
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
