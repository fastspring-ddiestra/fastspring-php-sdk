<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Details about overdue payment settings.
 */
class ResumeSubscriptionResponsePaymentOverdue extends JsonSerializableType
{
    /**
     * @var ?string $intervalUnit Unit of the overdue payment interval (e.g., week, month).
     */
    #[JsonProperty('intervalUnit')]
    public ?string $intervalUnit;

    /**
     * @var ?int $intervalLength Length of the overdue payment interval.
     */
    #[JsonProperty('intervalLength')]
    public ?int $intervalLength;

    /**
     * @var ?int $total Total number of overdue payment intervals allowed.
     */
    #[JsonProperty('total')]
    public ?int $total;

    /**
     * @var ?int $sent Number of overdue payment notifications already sent.
     */
    #[JsonProperty('sent')]
    public ?int $sent;

    /**
     * @param array{
     *   intervalUnit?: ?string,
     *   intervalLength?: ?int,
     *   total?: ?int,
     *   sent?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->intervalUnit = $values['intervalUnit'] ?? null;
        $this->intervalLength = $values['intervalLength'] ?? null;
        $this->total = $values['total'] ?? null;
        $this->sent = $values['sent'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
